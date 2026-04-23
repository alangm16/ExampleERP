<?php
$usuario=$_SESSION['usuario'];
?>
<script>
    <?php echo "var usuario = '$usuario';" ?>
</script>
<style>
    .custom-hover:hover {
        background-color: red !important;
        border-color: red !important;
    }
</style>

<main id="vue-content" v-cloak>
    <section >
        <div class="slider-active single-slider">
            <div class="">
                <div class="d-flex pt-50 pb-0 rounded-top" data-background="assets/img/bg/banner.jpg">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div data-animation="fadeInUp" data-delay=".3s" class="bg-light rounded-pill shadow py-2 px-5 d-inline-block align-items-center">
                                        <h4 class="mb-0">Bienvenido {{nombre_usuario}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border border-top-0 d-flex rounded-bottom  pb-30 ">
                </div>
            </div>
        </div>
    </section>

    <div>
        <div class="container">
            <div class="row">
                <div class="col-xl-3">
                </div>
                <div class="col-xl-9">
                    <div class="slider-active single-slider">
                        <div class="col-xl-12">
                            <div class="breadcrumb-wrapper py-0 my-3 rounded border border-left-0 shadow" data-animation="fadeInLeft" data-delay=".3s">
                                <!-- <div class="breadcrumb-text py-2 d-flex align-items-center">
                                    <h4>Mi cuenta</h4>
                                </div> -->
                                <ul class="breadcrumb-menu">
                                    <li><a :href="'<?php echo $ref_rel;?>perfil_cliente'">Mi Perfil</a></li>
                                    <!-- <li><span>Mi cuenta</span></li> -->
                                    <!-- <li><span>{{seccion_actual}}</span></li> -->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid" >
            <div class="row justify-content-center">
                <div class="col-lg-6 mb-3">
                    <!-- Primer div -->
                    <div class="card card-custom" style="max-height: 60vh!important;">
                        <div class="card-body mt-2">
                            <div class="text-center" >
                                <div class="symbol symbol-60 symbol-circle symbol-xl-90">
                                    <div class="symbol-label">
                                        <img src="assets/img/logo/no-image.png" alt="" style="background-position-y: -1px; border: 1px solid #EEF1F3; width:17%; border-radius: 50%">
                                    </div>
                                    <!-- <i class="symbol-badge symbol-badge-bottom bg-success" v-if="cliente.ARCHIVADO == '0'"></i>
                                    <i class="symbol-badge symbol-badge-bottom bg-danger" v-else></i> -->
                                </div>
                                <h4 class="font-weight-bold my-2">{{cliente.NOMBRE}}</h4>
                                <div class="text-muted mb-2">
                                    <i class="la la-map-marker mr-2 font-size-lg"></i> 
                                    {{direccion}}
                                </div>
                                <div class="text-muted mb-2">
                                    <i class="flaticon2-new-email mr-2 font-size-lg"></i> 
                                    {{cliente.EMAIL}}
                                </div>
                                <div class="text-muted mb-2">
                                    <i class="flaticon2-phone mr-2 font-size-lg"></i> 
                                    {{telefono}}
                                </div>
                                <!-- <span class="label label-light-success label-inline font-weight-bold label-lg" v-if="cliente.ARCHIVADO == '0'">Activo</span>
                                <span class="label label-light-danger label-inline font-weight-bold label-lg" v-else>Inactivo</span> -->
                                <br/>
                                <div class="d-flex justify-content-end p-2">
                                    <button class="btn btn-primary btn-sm custom-hover bg-primary-blue-ultra" @click="mostrarModal">Cambiar contraseña</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div style="max-height: 60vh!important;">
				    <!--begin::Header-->
				    <div class="card-header h-auto py-4">
				        <div class="card-title">
				            <h3 class="card-label">
				            	Datos generales
				            </h3>
				        </div>
				    </div>
				    <!--end::Header-->
				    <!--begin::Body-->
				    <div class="card-body py-4" style="">
						<div  data-scroll="true"  style="max-height: 32vh!important; overflow-x: hidden!important;">
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										RFC:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{informacion.RFC}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Razón social:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{informacion.RAZON_SOCIAL}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Banco:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{informacion.BANCO}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Número de cuenta:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{informacion.NO_CUENTA}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
							<div class="form-group row my-1 ml-4">
								<div class="d-flex flex-column align-items-cente py-2">
									<!--begin::Data-->
									<span class="text-muted font-weight-bold">
										Clabe interbancaria:
									</span>
									<!--end::Data-->
									<!--begin::Title-->
									<a href="#" class="text-dark-75 font-size-lg mb-1">
										{{informacion.CLAVE_INTERBANCARIA}}
									</a>
									<!--end::Title-->								
								</div>
							</div>
						</div>
					</div>
					<!--end::Body-->
				</div>
                </div>
                 <!-- Modal -->
                <div v-if="showModal" class="modal fade show d-block">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <!-- <img src="assets/img/logo/logo1.png" alt="Medicinas ULTRA" class="me-auto" style="width: 150px;"> -->                            
                            <button type="button" class="close" @click="cerrarModal">&times;</button>
                        </div>
                        
                        <div class="modal-body">
                            <p>Escribe tu contraseña para confirmar</p>
                            <input type="password" class="form-control" placeholder="Escribe tu contraseña" v-model="password">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger bg-primary-red-ultra" @click="cerrarModal">Cancelar</button>
                            <button type="button" class="btn btn-primary bg-primary-blue-ultra" @click="confirmarCambio">Confirmar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>