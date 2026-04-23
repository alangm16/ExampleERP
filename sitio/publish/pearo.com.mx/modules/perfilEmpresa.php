<div class="col-xl-8 order-xl-2">
    <div class="main-content" id="vue-content" v-cloak>
        <!--begin::Toolbar-->
        <div class="text-white">
            <ul class="nav nav-tabs nav-bolder nav-tabs-line nav-tabs-line-3x">
                <!--begin::Item-->
                <li class="nav-item mr-3">
                    <a class="nav-link active" data-toggle="tab">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Información</span>
                    </a>
                </li>
                <!--end::Item-->
                <!--begin::Item-->
                <li class="nav-item mr-3">
                    <a :href="'<?php echo $ref_rel; ?>activosEmpresa-all&id_empresa='+id_empresa+'&id_empleado=<?php echo $id_empleado ?>'" class="nav-link">
                        <span class="nav-icon">
                            <i class="fa-solid fa-rectangle-list"></i>
                        </span>
                        <span class="nav-text font-size-lg">Activos</span>
                    </a>
                </li>
                <!--end::Item-->
            </ul>
        </div>
        <!--end::Toolbar-->
        <div class="card bg-secondary shadow">
            <div class="card-header bg-white border-0">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h3 class="mb-0">Visualiza y configura el perfil de tu empresa</h3>
                    </div>
                    <div class="col-4 text-right">
                        <a href="#" @click="actualizaDatos" class="btn btn-sm btn-primary py-3">Actualizar</a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form>
                    <div class="pl-lg-4">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-nombre">Nombre</label>
                                    <input type="text" id="input-nombre" class="form-control form-control-alternative" v-model="empresaData.NOMBRE" disabled />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-rfc">Razón social</label>
                                    <input type="text" id="input-curp" class="form-control form-control-alternative" v-model="empresaData.RAZON_SOCIAL" disabled />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-rfc">Nombre comercial</label>
                                    <input type="text" id="input-rfc" class="form-control form-control-alternative" v-model="empresaData.NOMBRE_EMPRESA" disabled />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-nss">Giro</label>
                                    <input type="text" id="input-nss" class="form-control form-control-alternative" v-model.trim="empresaData.GIRO_EMPRESA" />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-email">Tamaño</label>
                                    <input type="text" id="input-email" class="form-control form-control-alternative" v-model.trim="empresaData.TAMANO_EMPRESA" />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-telefono">Dirección</label>
                                    <input type="text" id="input-telefono" class="form-control form-control-alternative" v-model.trim="empresaData.DIRECCION_EMPRESA" />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-fecha">Contacto</label>
                                    <input type="text" id="input-fecha" class="form-control form-control-alternative" v-model="empresaData.NOMBRE_CONTACTO" />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-permisos">Puesto</label>
                                    <input type="text" id="input-permisos" class="form-control form-control-alternative" v-model="empresaData.PUESTO_CONTACTO" />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                    <label class="form-control-label" for="input-status">Email</label>
                                    <input type="text" id="input-status" class="form-control form-control-alternative" v-model="empresaData.EMAIL_CONTACTO" />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label" for="input-area">Telefono</label>
                                    <input type="text" id="input-area" class="form-control form-control-alternative" v-model="empresaData.TELEFONO_CONTACTO" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4" />
                </form>
            </div>
        </div>
    </div>
</div>
<?= $_REQUEST['id_empresa'] ? '<script>var id_empresa = '.$_REQUEST['id_empresa'].'</script>' : '<script>var id_empresa = null </script>'?>