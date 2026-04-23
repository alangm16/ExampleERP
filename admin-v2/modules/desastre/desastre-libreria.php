<style>
	#datatable-metabooks tbody tr:hover {
       background-color: #F6F6F7;
    }

    .titulo_libro {
    	color: #3699FF !important; 
    	cursor: pointer;
    }
</style>
<script src="https://kit.fontawesome.com/62f19f8840.js" crossorigin="anonymous"></script>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5  class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Librería
				</h5>
				<!--end::Title-->
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
			</div>
			<!--end::Details-->
			<div class="dropdown">
				<button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			    Actualizar inventario
				</button>

				<div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
			    	<a class="dropdown-item cursor-pointer" @click="actualizar_recien_agregados">Libros recién agregados</a>
			    	<a class="dropdown-item cursor-pointer" @click="actualizar_inventario_completo">Todo los libros</a>
			  </div>
			</div>
		</div>
	</div>
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<!--begin::Toolbar-->
					<div class="card-toolbar">
						<ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link active" id="datosGenerales" data-toggle="tab" href="#producto_datos_generales">
									<span class="svg-icon svg-icon-primary svg-icon-2x mr-2"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Clipboard-check.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
								    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								        <rect x="0" y="0" width="24" height="24"/>
								        <path d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z" fill="#000000" opacity="0.3"/>
								        <path d="M10.875,15.75 C10.6354167,15.75 10.3958333,15.6541667 10.2041667,15.4625 L8.2875,13.5458333 C7.90416667,13.1625 7.90416667,12.5875 8.2875,12.2041667 C8.67083333,11.8208333 9.29375,11.8208333 9.62916667,12.2041667 L10.875,13.45 L14.0375,10.2875 C14.4208333,9.90416667 14.9958333,9.90416667 15.3791667,10.2875 C15.7625,10.6708333 15.7625,11.2458333 15.3791667,11.6291667 L11.5458333,15.4625 C11.3541667,15.6541667 11.1145833,15.75 10.875,15.75 Z" fill="#000000"/>
								        <path d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z" fill="#000000"/>
								    </g>
								</svg><!--end::Svg Icon--></span>
									<span class="nav-text font-size-lg">Inventario</span>
								</a>
							</li>
							<!--end::Item-->
							<!--begin::Item-->
							<li class="nav-item mr-3">
								<a class="nav-link" id="datosEntrada" data-toggle="tab" href="#producto_datos_entradas">
									<span class="svg-icon svg-icon-primary svg-icon-2x mr-2"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Home\Library.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
								    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								        <rect x="0" y="0" width="24" height="24"/>
								        <path d="M5,3 L6,3 C6.55228475,3 7,3.44771525 7,4 L7,20 C7,20.5522847 6.55228475,21 6,21 L5,21 C4.44771525,21 4,20.5522847 4,20 L4,4 C4,3.44771525 4.44771525,3 5,3 Z M10,3 L11,3 C11.5522847,3 12,3.44771525 12,4 L12,20 C12,20.5522847 11.5522847,21 11,21 L10,21 C9.44771525,21 9,20.5522847 9,20 L9,4 C9,3.44771525 9.44771525,3 10,3 Z" fill="#000000"/>
								        <rect fill="#000000" opacity="0.3" transform="translate(17.825568, 11.945519) rotate(-19.000000) translate(-17.825568, -11.945519) " x="16.3255682" y="2.94551858" width="3" height="18" rx="1"/>
								    </g>
								</svg><!--end::Svg Icon--></span>
									<span class="nav-text font-size-lg">Metabooks</span>
								</a>
							</li>
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
					<div class="tab-content">
						<!--begin::Tab-->
						<div class="tab-pane show active px-7" id="producto_datos_generales" role="tabpanel">
			<!--begin::Card-->
			<form class="" v-cloak>
				<div class="row mb-8 align-middle">
					<div class="col-md-4 my-2 my-md-0 px-0" style="max-width: 17%;">
						<div class="d-flex align-items-center">
						<select class="form-control datatable-input" v-model="op_proveedor" id="op_proveedor" style="width: 100%">
							<!--<option :value = "{selected: ''}">-- cualquier proveedor --</option>-->
							<option v-for="proveedor in proveedores" v-bind:value="proveedor.NOMBRE">{{proveedor.NOMBRE}}</option>
						</select>
						</div>
					</div>
					<div class="col-md-4 my-2 my-md-0 px-0" style="max-width: 17%;">
						<div class="d-flex align-items-center">
						<select class="form-control datatable-input" v-model="op_editorial" id="op_editorial" style="width: 100%">
							<!--<option :value = "{selected: ''}">-- cualquier editorial --</option>-->
							<option v-for="editorial in editoriales" v-bind:value="editorial.NOMBRE">{{editorial.NOMBRE}}</option>
						</select>
						</div>
					</div>
					<div class="col-xl-4 col-lg-5 align-self-end  btn-filtos">
						<button class="btn btn-primary btn-primary--icon" @click="obtener_productos_inventario_filtrado">
							<span>
								<i class="la la-search"></i>
								<span>Buscar</span>
							</span>
						</button>
						<button class="btn btn-secondary btn-secondary--icon" @click="quitar_filtros_inventario">
							<span>
								<i class="la la-close"></i>
								<span>Quitar filtros</span>
							</span>
						</button>
					</div>
				</div>
			</form>	
			<div class="card card-custom">
						<!--begin: Datatable-->
					<table class="table table-separate table-head-custom table-checkable" id="datatable-inventario">
							<thead class="">
								<tr>
									<th>Titulo</th>									
									<th>ISBN</th>
									<th>Autor</th>
									<th>Editorial</th>
									<th>Proveedor</th>
								</tr>
							</thead>
					</table>
						<!--end: Datatable-->							
				<!--end::Card-->
			<!--end::Container-->
		</div>
						</div>
						<!--end::Tab-->
						<!--begin::Tab-->
						<div class="tab-pane px-7" id="producto_datos_entradas" role="tabpanel">
							<!--begin::Card-->
			<form class="" v-cloak>
				<div class="row mb-8 align-middle">
					<div class="col-md-4 my-2 my-md-0 px-0" style="max-width: 25%;">
						<div class="d-flex align-items-center">
						<select class="form-control datatable-input" v-model="op_editorial_M" id="op_editorial_M" style="width: 100%">
							<!--<option :value = "{selected: ''}">-- cualquier editorial --</option>-->
							<option v-for="editorial in editoriales_M" v-bind:value="editorial.EDITORIAL">{{editorial.EDITORIAL}}</option>
						</select>
						</div>
					</div>
					<div class="col-xl-4 col-lg-5 align-self-end  btn-filtos">
						<button class="btn btn-primary btn-primary--icon" @click="obtener_productos_metabooks_filtrado">
							<span>
								<i class="la la-search"></i>
								<span>Buscar</span>
							</span>
						</button>
						<button class="btn btn-secondary btn-secondary--icon" @click="quitar_filtros_metabooks">
							<span>
								<i class="la la-close"></i>
								<span>Quitar filtros</span>
							</span>
						</button>
					</div>
				</div>
			</form>	
			<div class="card card-custom">
						<!--begin: Datatable-->
					<table class="table hover table-separate table-head-custom table-checkable" id="datatable-metabooks">
							<thead class="">
								<tr>
									<th>Titulo</th>									
									<th>ISBN</th>
									<th>Autor</th>
									<th>Editorial</th>
									<th>Fecha de publicación</th>
								</tr>
							</thead>
					</table>
						<!--end: Datatable-->							
				<!--end::Card-->
						</div>
						<!--end::Tab-->
					</div>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
</div>