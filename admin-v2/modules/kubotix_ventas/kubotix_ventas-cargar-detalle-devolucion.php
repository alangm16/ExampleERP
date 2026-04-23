<div class="subheader py-2 py-lg-4 subheader-solid" id="vue-search" v-cloak>
	<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
		<!--begin::Info-->
		<div class="d-flex align-items-center flex-wrap mr-1">
			<h6 class="text-dark mt-2 mb-2 mr-5">Detalle de devolución</h6>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
			<span>  
				Folio: <strong>{{codigo_orden}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  
				Cliente: <strong> {{nombre_cliente}} </strong>			
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
			<span>  		
				Almacén: <strong>{{nombre_almacen}} </strong> 
			</span>
			<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 ml-5 bg-gray-200"></div>
		</div>
		<!--end::Info-->
		<!--begin::Toolbar-->
		<div class="d-flex align-items-center">
			<div class="ml-2 mr-2" style="width:40%;">
				<select @click="change_motivos()" class="form-control form-control-sm form-control-solid" data-var-name="almacen_elegido" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" v-model="motivo_general">
					<option :value="null">Seleccionar motivo general</option>
					<option v-for="incidencia in incidencias_devolucion" :value="incidencia.ID">{{ incidencia.ID }} {{ incidencia.NOMBRE }}</option>
				</select>
			</div>
			<input type="number" style="width:45%;" min="0" v-model="value_general_inputs" id="kt_subheader_search_form" placeholder="Número para todos los campos" class="form-control form-control-sm form-control-solid">
			<a @click="llenar_inputs_tabla()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Coloca un número en el input de la izquierda y llena todos los productos de la lista con ese valor"> Llenar </a>
			<a @click="guardar_detalle()" class="btn btn-light-primary font-weight-bold btn-sm px-4 font-size-base ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Guardar el detalle"> Guardar </a>
		</div>
		<!--end::Toolbar-->
	</div>
		
</div>

<div class="content d-flex flex-column flex-column-fluid" id="vue-content" style="padding: 0px; position: relative; top: 5px;">
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container-fluid" v-cloak>
            <div class="row">
                <!--begin::Card-->
                <div class="card card-custom pb-4 " style="height: 80vh; width:78%; margin-right:1%; overflow-y: auto;">
                    <div class="card-header flex-wrap border-0 my-4 mx-4" style="padding: 0.5em; ">
						<div class="pb-5">
							<table id="tabla-productos-cargar" class="display">
								<thead>
									<tr>
										<th> ID </th>
										<th> SKU </th>
										<th> PRODUCTO </th>										
										<th> ENVIADOS </th>
										<th> DEVUELTOS </th>
										<th> PRECIO</th>
										<th> POR DEVOLVER</th>
										<th> MOTIVO </th>
										<th> COMENTARIOS </th>
									</tr>
								</thead>
								<tbody>
								</tbody>
							</table>
						</div>
                    </div>
                </div>
                <!--end::Card-->

                <!--begin::Card Resumen de carga a la orden-->
                <div class=" card card-custom" style="height: 80vh!important; width:21%;">
                    <div class="card-header flex-wrap" style="padding: 0.5em;">
						<span class="my-auto w-100 text-center" style="vertical-align: middle; color: rgb(102,0,0); font-weight: 600; font-size: 1.5em;">Resumen de devolución:</span>
						<div class="my-auto w-100 text-center">
                            PRODUCTOS: <b>{{productos_en_carga.length}} </b>
                            <span class="text-muted"><b> | </b> </span>
                            TOTAL: <b>{{num_total_productos}} </b>
                        </div>
					</div>
					<div class="card-header flex-wrap" style="padding: 0.5em 0.5em; border: 0;  overflow-y: auto;">
						<div v-for="producto in productos_en_carga" class=" w-100 mx-2 my-2 px-2 pt-3 pb-4 w-100" style="border: 1px solid #ABABAB; border-radius: 5px;">
							<center>
								<span>
									[ ID: <strong>  {{producto.ID}} </strong> ] <strong> {{producto.SKU}} </strong> (SKU)
								</span>
									<br>
								<span> {{producto.NOMBRE_PRODUCTO}} </span>
								<span class="">
									<strong style="font-size: 1.3em;"> &nbsp;&nbsp; x{{producto.CANTIDAD}} </strong>
								</span>
							</center>
						</div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
		</div>
		<!--end::Container-->
	</div>
    <!--end::Entry-->
</div>

<?= 
// Búsqueda
	$_REQUEST['b'] ? '
	<script>var global_busqueda = "'.$_REQUEST['b'].'"</script>' : '
	<script>var global_busqueda = null; </script>'
?>

<?= 
// Paginación
	$_REQUEST['p'] ? '
	<script>var global_pagina = '.$_REQUEST['p'].'</script>' : '
	<script>var global_pagina = 1; </script>'
?>

<!-- Recibe por método POST la orden de salida (medida de seguridad) -->
<script>
  var global_id_orden_salida = '<?= $_POST['id_orden_salida'] ?? '' ?>';
</script>