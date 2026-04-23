<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?> 
<div class="content d-flex flex-column flex-column-fluid" v-cloak id="vue-content">
	<div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Info-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<a onclick="window.history.back();" class="btn btn-transparent-primary btn-hover-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Regresar">
					<i class="far fa-caret-square-left"></i>
				</a>
				<h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					Categorias
				</h5>
				<!--begin::Separator-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
				<!--end::Separator-->
				<!--begin::Search Form-->
				<div class="d-flex align-items-center" id="kt_subheader_search">
					<span class="text-dark-50 font-weight-bold" id="kt_subheader_total">Administra las categorias de tus proyectos</span>
				</div>
				<!--end::Search Form-->
			</div>
			<!--end::Info-->
			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<a class="btn btn-success btn-sm ml-2" target="_blank" v-on:click="show_modal_categoria('insertar')">
					<i class="ki ki-plus icon-sm"></i>
					crear categoría
				</a>
			</div>
			<!--end::Toolbar-->
		</div>
	</div>
	<!--begin::Entry-->
	<div class="d-flex flex-column-fluid">
		<!--begin::Container-->
		<div class="container"> 
			<!--begin::Card-->
			<div class="card card-custom">
				<!--begin::Card header-->
				<!-- <div class="card-header card-header-tabs-line nav-tabs-line-3x">
					<h5 class="text-dark font-weight-bold">Datos generales del proyecto</h5>
				</div> -->
				<!--end::Card header-->
				<div class="card-body">
					<!--begin::Row-->
					<div class="row shadow p-6 mb-5 bg-white rounded" v-for="(categoria, key) in categorias">
						<div class="col-12 d-flex flex-wrap align-items-center">
							<h5 class="font-weight-bold mb-sm-0">
								{{categoria.NOMBRE_CATEGORIA_N1}}
							</h5>
							<a class="ml-5 btn btn-success btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Editar categoria" v-on:click="show_modal_categoria('editar',categoria.ID_CATEGORIA)">
								<i class="fas fa-edit icon-nm"></i>
							</a>
							<a v-on:click="show_modal_subcategoria('insertar', 0, categoria.ID_CATEGORIA)" class="ml-5 btn btn-success btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Agregar subcategoria">
								<i class="fas fa-plus icon-nm"></i>
							</a>
							<a class="ml-5 btn btn-danger btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar categoria" v-on:click="eliminar_categoria(categoria.ID_CATEGORIA)">
								<i class="fas fa-trash icon-nm"></i>
							</a>
							<a v-if="key > 0" class="ml-5 btn btn-primary btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Mover arriba" v-on:click="mover_categoria('arriba',categoria.ID_CATEGORIA)">
								<i class="fas fa-arrow-up icon-nm"></i>
							</a>
							<a v-if="key + 1 < categorias.length" class="ml-5 btn btn-primary btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Mover abajo" v-on:click="mover_categoria('abajo',categoria.ID_CATEGORIA)">
								<i class="fas fa-arrow-down icon-nm"></i>
							</a>
						</div>
						<div class="col-12 col-md-6 col-xl-4 py-6 d-flex flex-column align-items-sm-center" v-for="( subcategoria, key2) in categoria.SUBCATEGORIAS">
							<span>{{subcategoria.NOMBRE_CATEGORIA_N2}}</span>
							<div class="mt-4">
								<a v-if="key2 > 0" v-on:click="mover_subcategoria('arriba', subcategoria.ID_SUBCATEGORIA)" class="btn btn-primary btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Mover arriba">
									<i class="fas fa-arrow-left icon-nm"></i>
								</a>
								<a class="ml-5 btn btn-success btn-sm btn-icon" v-on:click="show_modal_subcategoria('editar', subcategoria.ID_SUBCATEGORIA)" data-toggle="tooltip" data-placement="top" data-original-title="Editar subcategoria">
									<i class="fas fa-edit icon-nm"></i>
								</a>
								<a class="ml-5 btn btn-danger btn-sm btn-icon" data-toggle="tooltip" data-placement="top" data-original-title="Eliminar subcategoria" v-on:click="eliminar_subcategoria(subcategoria.ID_SUBCATEGORIA)">
									<i class="fas fa-trash icon-nm"></i>
								</a>
								<a v-if="key2 + 1 < categoria.SUBCATEGORIAS.length" v-on:click="mover_subcategoria('abajo', subcategoria.ID_SUBCATEGORIA)" data-toggle="tooltip" data-placement="top" data-original-title="Mover abajo" class="ml-5 btn btn-primary btn-sm btn-icon">
									<i class="fas fa-arrow-right icon-nm"></i>
								</a>
							</div>
						</div>
					</div>
					<!--end::Row-->
				</div>
			</div>
			<!--end::Container-->
		</div>
		<!--end::Entry-->
	</div>
	<!--end::Entry-->
	<div class="modal fade" id="modal-nueva-categoria" role="dialog" tabindex="-1" aria-labelledby="basicModalLabel3" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modal-nueva-categoria-label">Nueva/Editar categoría</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label class="col-md-3 label-control" for="categoria">Categoría</label>
              <div class="col-md-9">
                <input type="text" id="categoria" v-model.trim="categoria.NOMBRE_CATEGORIA_N1" class="form-control">
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-success" v-on:click="guardar_categoria()">Guardar</button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="modal-nueva-subcategoria" role="dialog" tabindex="-1" aria-labelledby="basicModalLabel3" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modal-nueva-subcategoria-label">Nueva/Editar subcategoría</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group row">
              <label class="col-md-3 label-control" for="subcategoria">Subcategoría</label>
              <div class="col-md-9">
                <input type="text" id="subcategoria" v-model.trim="subcategoria.NOMBRE_CATEGORIA_N2" class="form-control">
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-success" v-on:click="guardar_subcategoria()">Guardar</button>
          </div>
        </div>
      </div>
    </div>
</div>