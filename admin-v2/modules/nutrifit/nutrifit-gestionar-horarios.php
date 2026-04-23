<?= $_REQUEST['id'] ? '<script>var id_instructor = '.$_REQUEST['id'].'</script>' : '<script>var id_instructor = null </script>'?>; 
<style>
  .img-instructor{
    width: 100%;
  }
  @media screen and (max-width: 576px) {
      .img-instructor{
    width: 35%;
  }
  .centrar-info-instructor{
    display:flex;
    justify-content: center;
    align-items: center;
  }
  }
</style>
<!--begin::Page Vendors Styles(used by this page)-->
<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />

<div id="vue-content">
	<div class="subheader py-2 py-lg-2 subheader-solid" id="kt_subheader">
		<div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
			<!--begin::Details-->
			<div class="d-flex align-items-center flex-wrap mr-2">
				<!--begin::Title-->
				<h5 id="vistaNombre" class="text-dark font-weight-bold mt-2 mb-2 mr-5">
					<?= $VISTA->VISTA; ?>
				</h5>
				<!--end::Title-->
				<div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
			</div>
      			<!--begin::Toolbar-->
			<div class="d-flex align-items-center">
				<!--begin::Dropdown-->
				<div class="btn-group ml-2">
					<button type="button" @click="guardar_horarios()" class="btn btn-primary font-weight-bold btn-sm px-3 font-size-base" :disabled="camposIncorrectos">
						Guardar
					</button>
					<!-- <button type="button" class="btn btn-primary font-weight-bold btn-sm px-3 font-size-base dropdown-toggle dropdown-toggle-split" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button>
					<div class="dropdown-menu dropdown-menu-sm p-0 m-0 dropdown-menu-right">
						<ul class="navi py-5">
							<li class="navi-item">
								<a href="#" @click="editar_cliente(1)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-writing"></i>
									</span>
									<span class="navi-text">Actualizar y seguir</span>
								</a>
							</li>
							<li class="navi-item">
								<a href="#" @click="editar_cliente(3)" class="navi-link">
									<span class="navi-icon">
										<i class="flaticon2-hourglass-1"></i>
									</span>
									<span class="navi-text">Actualizar y salir</span>
								</a>
							</li>
						</ul>
					</div> -->
				</div>
				<!--end::Dropdown-->

			</div>
			<!--end::Toolbar-->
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
								<a class="nav-link" href="./?view=nutrifit-instructores&menu=nutrifit-instructores">
									<span class="nav-text font-size-lg">Lista de personal</span>
								</a>
							</li>
							<li class="nav-item mr-3">
								<a class="nav-link active" data-toggle="tab" href="#anuncio_datos_generales">
									<span class="nav-text font-size-lg">Gestión horarios</span>
								</a>
							</li>
							<!--end::Item-->
						</ul>
					</div>
					<!--end::Toolbar-->
				</div>
				<!--end::Card header-->
				<!--begin::Card body-->
				<div class="card-body">
          <form class="container">
            <div class="row gestionar-horario-instructor" style="margin: 0 2rem;">
              <div class="col-xl-7 col-lg-8 col-md-12">
                <div class="row gestionar-horario-instructor">
                  <div class="col-xl-3 col-lg-4 col-md-2 col-sm-3 centrar-info-instructor">
                    <img :src="instructor.FOTO" class="img-instructor" alt="">
                  </div>
                  <div class="col-xl-9 col-lg-8 col-md-7 col-sm-8 d-flex justify-content-end flex-column centrar-info-instructor">
                    <h5>{{instructor.NOMBRE}}</h5>
                    <p>{{instructor.EMAIL}}</p>
                    <p>{{instructor.INFORMACION}}</p>
                  </div>
                </div>
              </div>
              <div class="col-xl-5 col-lg-4 col-md-12">
                <div class="row">
                  <div class="col-12 col-xl-5 col-lg-12 col-sm-4 d-flex align-items-center"><label for="">Duración entre citas</label></div>
                  <div class="col-12 col-xl-7 col-lg-12 col-sm-4">
                    <select v-model="duracionEntreCitas" style="width: 100%;" class="form-control">
                      <option v-for="tiempo in tiemposEntreCitas" :value="tiempo">{{tiempo.TEXTO}}</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
            <!--end::Row-->
            <div class="row" style="margin: 0 2rem;">
              <div class="col-12 col-xl-6">
                <div class="row">
                  <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                    Horarios &nbsp;
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;">
                      <path d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zm1 16h-2v-2h2v2zm.976-4.885c-.196.158-.385.309-.535.459-.408.407-.44.777-.441.793v.133h-2v-.167c0-.118.029-1.177 1.026-2.174.195-.195.437-.393.691-.599.734-.595 1.216-1.029 1.216-1.627a1.934 1.934 0 0 0-3.867.001h-2C8.066 7.765 9.831 6 12 6s3.934 1.765 3.934 3.934c0 1.597-1.179 2.55-1.958 3.181z"></path>
                    </svg>
                  </label>
                  <div class="col-sm-8 col-xl-9 my-md-2 d-flex align-items-center">
                    <div class="line" style="height: 1px;  width: 100%; background:#E5E5E5;"></div>
                  </div>
                </div>
                <div class="container">
                  <div class="row mb-1" v-for="(horario, indexHorario) in horarios">
                    <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">Dia</label>
                    <div class="col-sm-6 col-xl-7 my-md-2">
                      <select class="form-control" v-model="horario.DIA">
                        <option v-for="dia in diasSemana">{{dia}}</option>
                      </select>
                    </div>
                    <div class="col-sm-1 col-xl-1 d-flex justify-content-center align-items-center">
                        <i v-if="horarios.length > 1" @click="quitarHorario(horario, indexHorario)" class="flaticon2-trash text-danger c-pointer mr-1" style="font-size: 20px;"></i>
                    </div>
                    <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                    </label>
                    <label class="col-sm-2 col-xl-2 col-form-label text-md-end my-md-2">
                        Inicio
                    </label>
                    <div class="col-sm-5 col-xl-6 my-md-2">
                        <input type="time" class="form-control" v-model="horario.INICIO" >
                    </div>
                    <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                    </label>
                    <label class="col-sm-2 col-xl-2 col-form-label text-md-end my-md-2">
                        Fin
                    </label>
                    <div class="col-sm-5 col-xl-6 my-md-2">
                        <input type="time" class="form-control" v-model="horario.FIN">
                    </div>
                    <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                    </label>
                    <label class="col-sm-2 col-xl-3 col-form-label text-md-end my-md-2">
                    </label>
                  </div>
                  <div class="row d-flex justify-content-end">
                    <label for="mosaico" class="col-sm-6 col-xl-6 col-form-label text-md-end">
                      <a @click="addHorario()" class="btn btn-primary waves-effect waves-light w-100">Agregar horario</a>
                    </label>
                  </div>
                </div>
              </div>
              <div class="col-12 col-xl-6">
                <div class="row">
                  <label class="col-sm-4 col-xl-4 col-form-label text-md-end my-md-2">
                    Días feriados &nbsp;
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;">
                      <path d="M12 2C6.486 2 2 6.486 2 12s4.486 10 10 10 10-4.486 10-10S17.514 2 12 2zm1 16h-2v-2h2v2zm.976-4.885c-.196.158-.385.309-.535.459-.408.407-.44.777-.441.793v.133h-2v-.167c0-.118.029-1.177 1.026-2.174.195-.195.437-.393.691-.599.734-.595 1.216-1.029 1.216-1.627a1.934 1.934 0 0 0-3.867.001h-2C8.066 7.765 9.831 6 12 6s3.934 1.765 3.934 3.934c0 1.597-1.179 2.55-1.958 3.181z"></path>
                    </svg>
                  </label>
                  <div class="col-sm-8 col-xl-8 my-md-2 d-flex align-items-center">
                    <div class="line" style="height: 1px;  width: 100%; background: #E5E5E5;"></div>
                  </div>
                </div>
                <div class="container">
                  <div class="row" v-for="(fecha, indexFecha) in fechasDeshabilitadas">
                    <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                        Día {{indexFecha+1}}
                    </label>
                    <div class="col-sm-5 col-xl-6 my-md-2 d-flex align-items-center">
                        <input type="date" class="form-control" v-model="fecha.FECHA">
                    </div>
                    <div class="col-sm-1 col-xl-1 d-flex justify-content-center align-items-center">
                        <i @click="quitarFechaDeshabilitada(fecha.FECHA, indexFecha)" class="flaticon2-trash text-danger c-pointer mr-1" style="font-size: 20px;"></i>
                    </div>
                  </div>
                </div>
                <label class="col-sm-4 col-xl-3 col-form-label text-md-end my-md-2">
                </label>
                <label class="col-sm-2 col-xl-3 col-form-label text-md-end my-md-2">
                </label>
                <div class="row d-flex justify-content-end">
                  <div class="col-sm-6 col-xl-6 my-md-2">
                    <a class="btn btn-primary w-100" @click="agregarFechaDeshabilitada"> Agregar fecha </a>
                  </div>
                </div>
              </div>
            </div>
          </form>
				</div>
				<!--begin::Card body-->
			</div>
			<!--end::Card-->
		</div>
		<!--end::Container-->
	</div>
</div>