<div id="vue-search" class="subheader py-2 py-lg-4 subheader-solid">
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<div class="d-flex align-items-center flex-wrap mr-2">
			<h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Productos</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
			<div class="d-flex align-items-center">
				<div class="ml-5" style="width: 245px;">
					<div class="input-group input-group-sm">
						<input type="text" placeholder="Buscar productos" class="form-control">
						<div class="input-group-append">
							<span class="input-group-text">
								<i class="la la-search"></i>
							</span>
						</div>
					</div>
				</div>
				<div class="ml-2 btn-group">
					<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle">
						<i class="fas fa-filter icon-sm"></i> Filtros </button>
					<div class="dropdown-menu dropdown-menu-lg" style="min-width: 35vw;">
						<form class="px-8 py-8 ng-pristine ng-valid">
							<div class="row">
								<div class="col-6">
									<div class="form-group">
										<label>Elige una categoria</label>
										<br>
										<select id="selectCategoria" data-var-name="categoria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categoria" class="form-control form-control-sm form-control-solid select2-hidden-accessible" data-select2-id="selectCategoria" tabindex="-1" aria-hidden="true">
											<option value="" data-select2-id="2">Todos las categorias</option>
											<option value="51">CAFÉ (Café)</option>
											<option value="90">Cuadernos y libretas (CUA)</option>
											<option value="50">LIBROS (Libros)</option>
											<option value="52">Panadería (PAN)</option>
										</select>
										<span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="1" style="width: auto;">
											<span class="selection">
												<span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-selectCategoria-container">
													<span class="select2-selection__rendered" id="select2-selectCategoria-container" role="textbox" aria-readonly="true" title="Todos las categorias">Todos las categorias</span>
													<span class="select2-selection__arrow" role="presentation">
														<b role="presentation"></b>
													</span>
												</span>
											</span>
											<span class="dropdown-wrapper" aria-hidden="true"></span>
										</span>
									</div>
								</div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige un almacén</label>
										<br>
										<select id="selectAlmacen" data-var-name="almacen" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" class="form-control form-control-sm form-control-solid select2-hidden-accessible" data-select2-id="selectAlmacen" tabindex="-1" aria-hidden="true">
											<option value="" data-select2-id="4">Todos los almacenes</option>
											<option value="37">Desastre Del Valle (DE1)</option>
											<option value="38">Desastre TLALPAN (DE2)</option>
											<option value="62">Feria Claustro (FEC)</option>
											<option value="50">Franz Mayer (FRM)</option>
										</select>
										<span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="3" style="width: auto;">
											<span class="selection">
												<span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-selectAlmacen-container">
													<span class="select2-selection__rendered" id="select2-selectAlmacen-container" role="textbox" aria-readonly="true" title="Todos los almacenes">Todos los almacenes</span>
													<span class="select2-selection__arrow" role="presentation">
														<b role="presentation"></b>
													</span>
												</span>
											</span>
											<span class="dropdown-wrapper" aria-hidden="true"></span>
										</span>
									</div>
								</div>
								<div class="dropdown-divider col-12 mb-6"></div>
								<div class="col-6">
									<div class="form-group">
										<label>Elige un proveedor</label>
										<br>
										<select id="selectProveedor" data-var-name="proveedor" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor" class="form-control form-control-sm form-control-solid select2-hidden-accessible" data-select2-id="selectProveedor" tabindex="-1" aria-hidden="true">
											<option value="" data-select2-id="6">Todos los proveedores</option>
											<option value="449"> Mario Harrigan (MAH)</option>
											<option value="197">Alacraña (ALA)</option>
											<option value="278">Alboroto (ALB)</option>
											<option value="267">Alias (AL)</option>
											<option value="198">Almadía (ALM)</option>
											<option value="340">Analfabeta (ANA)</option>
											<option value="330">Apuntes (APU)</option>
											<option value="400">Árbol que nace torcido (AQN)</option>
											<option value="350">Autorx (AUT)</option>
											<option value="512">Banda Propia (BPR)</option>
											<option value="334">Bardos (BAR)</option>
											<option value="220">Bove (BOV)</option>
											<option value="463">Cacho y bache (CYB)</option>
											<option value="199">Cal y Arena (CAL)</option>
											<option value="200">Canta Mares (CAN)</option>
											<option value="572">Casapaís (CAP)</option>
											<option value="445">Chago (CHG)</option>
											<option value="313">Chuen (CHU)</option>
											<option value="202">CIDCLI (CID)</option>
											<option value="407">Cifuentes (CIF)</option>
											<option value="302">CINAR (CIN)</option>
											<option value="270">Círculo de Poesía (CDP)</option>
											<option value="201">Colofón (COL)</option>
											<option value="333">Comma ediciones (COM)</option>
											<option value="256">Concreto (CON)</option>
											<option value="327">Costco (COS)</option>
											<option value="277">Cuadritos (CUA)</option>
											<option value="281">Desastre (DES)</option>
											<option value="317">Desastre Del Valle (DDV)</option>
											<option value="342">Desastre Libros (DLI)</option>
											<option value="461">Dharma Books (DHA)</option>
											<option value="362">Día del libro 2024 (DDL)</option>
											<option value="204">Ediciones El Naranjo (NAR)</option>
											<option value="203">Ediciones ERA (ERA)</option>
											<option value="205">Editorial Gato Blanco (GAT)</option>
											<option value="513">Editorial Heredad (HER)</option>
											<option value="211">Editorial Moledro (MOL)</option>
											<option value="515">El Pasto Verde Records (PVR)</option>
											<option value="368">El perseguidor (ELP)</option>
											<option value="341">El Regreso del Bisonte (REG)</option>
											<option value="272">Elefanta (ELE)</option>
											<option value="366">Esdrújula editorial (ESD)</option>
											<option value="283">Fauna (FAU)</option>
											<option value="209">FEDS (FED)</option>
											<option value="214">Félix Schorle (FEL)</option>
											<option value="332">Fiebre (FIE)</option>
											<option value="328">Florería ilustrada (FLI)</option>
											<option value="433">Fondo de Cultura Económica (FCE)</option>
											<option value="425">Generación (GEN)</option>
											<option value="206">Grano de Sal (GRA)</option>
											<option value="207">Impronta Casa Editora (IMP)</option>
											<option value="213">Katsina (KAT)</option>
											<option value="208">La Cigarra (CIG)</option>
											<option value="216">La Miga (LAM)</option>
											<option value="217">La Murciélaga (MUR)</option>
											<option value="325">La Rifa (RIF)</option>
											<option value="324">Lado Libro (LAD)</option>
											<option value="426">Leetra (LEE)</option>
											<option value="264">Lenguaraz (LEN)</option>
											<option value="576">Letras Libres (LLB)</option>
											<option value="336">Librosampleados (AMP)</option>
											<option value="331">Lunaria (LUN)</option>
											<option value="421">Malabar (MBR)</option>
											<option value="405">Malpaís (MPS)</option>
											<option value="338">Malpaso (MAL)</option>
											<option value="210">Mangos de Hacha (MDH)</option>
											<option value="343">Máquina de aplausos (MAQ)</option>
											<option value="369">Mar Adentro (MAA)</option>
											<option value="276">Masa muerta (PAN)</option>
											<option value="446">Maya sabores rústicos (MSR)</option>
											<option value="451">Monomántico (MON)</option>
											<option value="265">Nadie (NAD)</option>
											<option value="303">Océano (OCE)</option>
											<option value="471">Paola Cuevas Loubet (PCL)</option>
											<option value="212">Paraíso Perdido (PAP)</option>
											<option value="422">Patricia Arredondo (PTA)</option>
											<option value="481">Penguin Random House (PRH)</option>
											<option value="301">Perla ediciones (PER)</option>
											<option value="318">Petra ediciones (PET)</option>
											<option value="444">Piedra del río (PDR)</option>
											<option value="450">Piedra Ediciones (PIE)</option>
											<option value="304">Pitzilein (PIT)</option>
											<option value="507">Plasma (PLA)</option>
											<option value="315">Polilla Editorial (POL)</option>
											<option value="416">Pollo Blanco (POB)</option>
											<option value="329">Realidad Onírica (RON)</option>
											<option value="511">Recienvenido (RCV)</option>
											<option value="263">Revista de la Universidad de México (RUM)</option>
											<option value="219">Rinoceronte (RIN)</option>
											<option value="514">Roga (ROG)</option>
											<option value="438">Salto Mortal (SMO)</option>
											<option value="402">Santiago Ruiz Velasco (SRV)</option>
											<option value="316">Saúl Trejo (SAU)</option>
											<option value="266">Sexto Piso (SP)</option>
											<option value="314">Siglo XXI (XXI)</option>
											<option value="218">Siranda Libros (SIR)</option>
											<option value="401">Sofi (SOF)</option>
											<option value="297">Tabaquería (TAB)</option>
											<option value="215">Té Quinto (TEQ)</option>
											<option value="462">Temblores (TMB)</option>
											<option value="245">Todo Poesía (TOD)</option>
											<option value="299">Totebags (TBS)</option>
											<option value="339">Totebags Nabor (TBN)</option>
											<option value="300">Turner (TUR)</option>
											<option value="305">UNAM (UNA)</option>
											<option value="545">Universidad Autónoma Metropolitana (UAM)</option>
										</select>
										<span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="5" style="width: auto;">
											<span class="selection">
												<span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-selectProveedor-container">
													<span class="select2-selection__rendered" id="select2-selectProveedor-container" role="textbox" aria-readonly="true" title="Todos los proveedores">Todos los proveedores</span>
													<span class="select2-selection__arrow" role="presentation">
														<b role="presentation"></b>
													</span>
												</span>
											</span>
											<span class="dropdown-wrapper" aria-hidden="true"></span>
										</span>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
				<a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> Buscar </a>
			</div>
			<span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">27877 resultados</span>
		</div>
		<div class="d-flex align-items-center">
			<a data-toggle="tooltip" data-placement="top" data-original-title="Elige un almacén y da clic aquí para descargar su inventario" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">
				<i class="fas fa-download icon-sm"></i> Inventario </a>
			<a data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> Nuevo producto </a>
		</div>
	</div>
</div>
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
	<div class="d-flex flex-column-fluid">
		<div class="container-fluid">
			<div class="card card-custom">
				<div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
					<div class="card-body table-responsive">
						<table ref="tableContainer" id="datatable-productos" class="table table-separate table-head-custom table-checkable" v-scroll="handleScroll">
							<!-- <thead :style="{ display: showStickyHeader ? 'table' : 'none' }" id="thead-sticky" style="display: none;position: fixed; top: 95px; z-index: 1000; background-color: white;">
								<tr>
									<th></th>
									<th style="width: 33%;">Producto</th>
									<th style="width: 12%;">Proveedor</th>
									<th style="width: 9%;">Almacén</th>
									<th style="width: 8%;">Existencias</th>
									<th style="text-align: center;">Precio</th>
									<th>Costo</th>
									<th style="width: 8%;">Margen</th>
									<th style="width: 11%;">Categoría</th>
									<th>Acciones</th>
								</tr>
							</thead> -->
							<thead>
								<tr>
									<th></th>
									<th>Producto</th>
									<th>Proveedor</th>
									<th>Almacén <i class="icon-sm text-primary far fa-question-circle"></i></th>
									<th>Existencias</th>
									<th style="text-align: center;">Precio</th>
									<th>Costo</th>
									<th>Margen</th>
									<th>Categoría</th>
									<th>Acciones</th>
								</tr>
							</thead>
							<tbody>
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Escritoras sobre escritoras. Letras Libres #314</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">00314</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Letras Libres </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 9 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $80.00 </td>
									<td style="text-align: center;"> $48.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Consolaciones de la Filosofía, Las. Letras Libres #315</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">00315</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Letras Libres </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 8 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $80.00 </td>
									<td style="text-align: center;"> $48.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Angriest Dog in the World, The</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">00003</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Recienvenido </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 3 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $250.00 </td>
									<td style="text-align: center;"> $162.50 </td>
									<td style="text-align: center;"> 35.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Verticalidad del fuego, La</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9798341048706</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Casapaís </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 9 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $395.00 </td>
									<td style="text-align: center;"> $276.50 </td>
									<td style="text-align: center;"> 30.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Un lugar sin nombre</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9798304244039</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Casapaís </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 14 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $395.00 </td>
									<td style="text-align: center;"> $276.50 </td>
									<td style="text-align: center;"> 30.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<label class="icon-arrow">
											<input type="checkbox" hidden="hidden" class="acordeon-toggle">
											<i class="fas fa-chevron-right"></i>
										</label>
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Árbol de ámbar, El</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786075906195</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Editorial Gato Blanco </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 3 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $250.00 </td>
									<td style="text-align: center;"> $150.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<label class="icon-arrow">
											<input type="checkbox" hidden="hidden" class="acordeon-toggle">
											<i class="fas fa-chevron-right"></i>
										</label>
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Sintiendo un chingo</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786075906171</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Editorial Gato Blanco </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $180.00 </td>
									<td style="text-align: center;"> $108.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Cinema Odyssey</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786075906157</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Editorial Gato Blanco </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 3 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $500.00 </td>
									<td style="text-align: center;"> $300.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<label class="icon-arrow">
											<input type="checkbox" hidden="hidden" class="acordeon-toggle">
											<i class="fas fa-chevron-right"></i>
										</label>
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Tráiganme la cabeza de Quentin Tarantino</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786073156776</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Penguin Random House </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 5 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $299.00 </td>
									<td style="text-align: center;"> $173.42 </td>
									<td style="text-align: center;"> 42.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<label class="icon-arrow">
											<input type="checkbox" hidden="hidden" class="acordeon-toggle">
											<i class="fas fa-chevron-right"></i>
										</label>
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Cocaína (Manual de usuario)</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786074297270</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Penguin Random House </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 4 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $179.00 </td>
									<td style="text-align: center;"> $103.82 </td>
									<td style="text-align: center;"> 42.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<label class="icon-arrow">
											<input type="checkbox" hidden="hidden" class="acordeon-toggle">
											<i class="fas fa-chevron-right"></i>
										</label>
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Ahora imagino cosas</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786073184069</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Penguin Random House </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 9 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $149.00 </td>
									<td style="text-align: center;"> $86.42 </td>
									<td style="text-align: center;"> 42.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Ciencia ficción travesti</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">978-987-4954-20-6</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Lenguaraz </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $404.00 </td>
									<td style="text-align: center;"> $242.40 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Ciencia ficción travesti</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">978-987-4954-20-6</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Lenguaraz </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre TLALPAN </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $404.00 </td>
									<td style="text-align: center;"> $242.40 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Ante el umbral: Los arcanos mayores del tarot</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789585463660</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Lenguaraz </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $405.00 </td>
									<td style="text-align: center;"> $243.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Ante el umbral: Los arcanos mayores del tarot</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789585463660</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Lenguaraz </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre TLALPAN </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $405.00 </td>
									<td style="text-align: center;"> $243.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Vida de María Sabina</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070312380</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $275.00 </td>
									<td style="text-align: center;"> $165.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Trabajo ya no es lo que fue, El</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789878011950</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $290.00 </td>
									<td style="text-align: center;"> $174.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Sistema de los objetos, El</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789682303470</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $210.00 </td>
									<td style="text-align: center;"> $126.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">S/Z</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070303012</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $305.00 </td>
									<td style="text-align: center;"> $183.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Pedagogía de los sueños posibles</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313561</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $320.00 </td>
									<td style="text-align: center;"> $192.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Palabras y las cosas, Las</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070302107</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $340.00 </td>
									<td style="text-align: center;"> $204.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Otro capitalismo tiene que ser posible</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313431</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 3 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $340.00 </td>
									<td style="text-align: center;"> $204.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Ómnibus de poesía mexicana</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789682317408</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $495.00 </td>
									<td style="text-align: center;"> $297.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Odi et Amo: Las cartas a Helena</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070311604</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $440.00 </td>
									<td style="text-align: center;"> $264.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Nosotros y los otros</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9788415555261</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $267.00 </td>
									<td style="text-align: center;"> $160.20 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Nosotros y los otros</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789682316555</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $415.00 </td>
									<td style="text-align: center;"> $249.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Neuronas de Dios, Las</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313394</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $320.00 </td>
									<td style="text-align: center;"> $192.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Mujeres</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070308406</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $325.00 </td>
									<td style="text-align: center;"> $195.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Mitologías</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313516</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 5 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $305.00 </td>
									<td style="text-align: center;"> $183.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Introducción a Foucault</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313608</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $250.00 </td>
									<td style="text-align: center;"> $150.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Intervenciones políticas</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789876295253</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $695.00 </td>
									<td style="text-align: center;"> $417.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Infancia es destino</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070312229</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $280.00 </td>
									<td style="text-align: center;"> $168.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Homo Academicus</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070301087</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $450.00 </td>
									<td style="text-align: center;"> $270.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Historia, ¿para qué?</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070312717</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $240.00 </td>
									<td style="text-align: center;"> $144.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Historia de la sexualidad, Vol. 3</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313493</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $305.00 </td>
									<td style="text-align: center;"> $183.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Hablemos de desigualdad (sin acostumbrarnos a ella)</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070312243</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $240.00 </td>
									<td style="text-align: center;"> $144.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Futbol a sol y sombra, El</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070306617</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $355.00 </td>
									<td style="text-align: center;"> $213.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Fuga de Siberia en un trineo de renos, La</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070312441</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $180.00 </td>
									<td style="text-align: center;"> $108.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Forma del cine, La</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789682313875</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $260.00 </td>
									<td style="text-align: center;"> $156.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Estudios culturales en tiempo futuro</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789876292313</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $520.00 </td>
									<td style="text-align: center;"> $312.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Era del conspiracionismo, La</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313073</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $240.00 </td>
									<td style="text-align: center;"> $144.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Entre risas y algún que otro llanto</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313578</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $330.00 </td>
									<td style="text-align: center;"> $198.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Enseñanza del derecho como una forma de acción política, La</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789876292085</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $235.00 </td>
									<td style="text-align: center;"> $141.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Elogio de la impureza</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313400</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $240.00 </td>
									<td style="text-align: center;"> $144.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">El sentido del cine</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789682312236</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $260.00 </td>
									<td style="text-align: center;"> $156.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">El poder de los afectos en la política</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789878012254</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $220.00 </td>
									<td style="text-align: center;"> $132.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">El origen de la hermenéutica de sí: Conferencias de Dartmouth, 1980</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313547</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $285.00 </td>
									<td style="text-align: center;"> $171.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">El nuevo régimen de las desigualdades solitarias</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313660</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $350.00 </td>
									<td style="text-align: center;"> $210.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Ecos de historia, ¿para qué?</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9786070313622</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 2 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $240.00 </td>
									<td style="text-align: center;"> $144.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
								<tr role="row" class="odd">
									<td>
										<!---->
									</td>
									<td>
										<span style="width: 250px;">
											<div class="d-flex align-items-center">
												<div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
													<img src="assets/media/clever/no-image.png" alt="photo">
												</div>
												<div class="ml-4">
													<div class="text-dark-75 font-size-lg mb-0">Diccionario de la lengua náhuatl</div>
													<a href="#" class="text-muted font-weight-bold text-hover-primary">9789682305733</a>
												</div>
											</div>
										</span>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Siglo XXI </div>
									</td>
									<td>
										<div class="font-weight-bold text-muted"> Desastre Del Valle </div>
									</td>
									<td style="text-align: center;">
										<div class="font-weight-bolder font-size-lg mb-0"> 1 </div>
									</td>
									<td class="font-weight-bolder font-size-lg" style="text-align: center;"> $835.00 </td>
									<td style="text-align: center;"> $501.00 </td>
									<td style="text-align: center;"> 40.00% </td>
									<td>
										<span class="label label-inline label-light-success font-weight-bold"> Libros </span>
									</td>
									<td>
										<div class="btn-group dropdown">
											<button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
											<div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
												<a class="dropdown-item">Perfil</a>
												<a class="dropdown-item">Entrada</a>
												<a class="dropdown-item">Editar</a>
												<div class="dropdown-divider"></div>
												<a class="dropdown-item">Eliminar</a>
											</div>
										</div>
									</td>
								</tr>
								<!---->
							</tbody>
						</table>
						<div class="col-12">
							<div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
								<div class="d-flex flex-wrap py-2 mr-3">
									<a class="btn btn-icon btn-sm btn-light mr-2 my-1 disabled">
										<i class="ki ki-bold-double-arrow-back icon-xs"></i>
									</a>
									<a class="btn btn-sm btn-light mr-2 my-1 disabled">
										<i class="ki ki-bold-arrow-back icon-xs"></i> Anterior </a>
									<span class="text-muted ml-20 mr-20 mt-5">Página 1 de 558</span>
									<a class="btn btn-sm btn-light mr-2 my-1"> Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
									</a>
									<a class="btn btn-icon btn-sm btn-light mr-2 my-1">
										<i class="ki ki-bold-double-arrow-next icon-xs"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div style="display: none !important;">
						<table id="tabla-inventario" data-cols-width="30,35,35,20,50,14,15" class="table">
							<thead class="thead">
								<tr>
									<th data-exclude="false" scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">ALMACEN</th>
									<th data-exclude="false" scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">PROVEEDOR</th>
									<th data-exclude="false" scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">CATEGORIA</th>
									<th scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">SKU</th>
									<th scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">PRODUCTO</th>
									<th scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">PRECIO</th>
									<th scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">EXISTENCIAS</th>
								</tr>
							</thead>
							<tbody></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<form id="form-operaciones-externas" method="POST" action="" style="display: none;" class="ng-pristine ng-valid">
		<input type="hidden" id="id_producto" name="id_producto" value="" autocomplete="off">
	</form>
</div>