<div class="col-xl-8 order-xl-2">
  <div class="main-content" id="vue-content" v-cloak>
    <!--begin::Toolbar-->
    <div class="text-white">
      <ul class="nav nav-tabs nav-bolder nav-tabs-line nav-tabs-line-3x">    
        <!--begin::Item-->
        <li v-if="id_empleado2 === ''" class="nav-item mr-3">
          <a href="<?=$ref_rel?>perfilEmpleado&id_empleado=<?=$id_empleado?>" class="nav-link">
            <span class="nav-icon">
              <i class="fa-solid fa-rectangle-list"></i>
            </span>
            <span class="nav-text font-size-lg">Información</span>
          </a>
        </li>
        <!--end::Item-->
        <!--begin::Item-->
        <li v-if="id_empleado2 === ''" class="nav-item mr-3">
            <a href="<?php echo $ref_rel; ?>employeeList-docs&id_empleado=<?php echo $id_empleado?>" class="nav-link">
                <span class="nav-icon">
                    <i class="fa-solid fa-rectangle-list"></i>
                </span>
                <span class="nav-text font-size-lg">Documentos</span>
            </a>
        </li>
        <!--end::Item-->
        <!--begin::Item-->
        <li v-if="id_empleado2 === ''" class="nav-item mr-3">
          <a href="<?php echo $ref_rel; ?>employeeList-assets&id_empleado=<?php echo $id_empleado?>" class="nav-link">
            <span class="nav-icon">
              <i class="fa-solid fa-rectangle-list"></i>
            </span>
            <span class="nav-text font-size-lg">Activos</span>
          </a>
        </li>
        <!--end::Item-->
        <!--begin::Item-->
        <li v-if="id_empleado2 === ''" class="nav-item mr-3">
            <a href="<?php echo $ref_rel; ?>estatus-solicitud&id_empleado=<?php echo $id_empleado?>" class="nav-link">
                <span class="nav-icon">
                    <i class="fa-solid fa-rectangle-list"></i>
                </span>
                <span class="nav-text font-size-lg">Solicitudes</span>
            </a>
        </li>
      <!--end::Item-->
       <!--begin::Item-->
       <li class="nav-item mr-3" v-show="nothire == false">
            <a class="nav-link">
                <span class="nav-icon">
                    <i class="fa-solid fa-rectangle-list"></i>
                </span>
                <span class="nav-text font-size-lg">Mensaje de bienvenida</span>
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
            <h3 class="mb-0" >Bienvenido {{empleado.NOMBRE}}</h3>
          </div>
          <div class="col-2 text-right">
          </div>
        </div>
        <div class="card-body">
          <div >
            <label class="form-control-label mr-3 row text-xl" for="input-nombre">Mensaje de bienvenida</label>
            <label class="row" v-html="msnjeBnven"></label>
					</div>
          <div class="form-group row" style="margin-bottom: 4px">
            <label class="form-control-label text-xl" for="input-nombre">Documentos requeridos (Subir solo los documentos marcados)</label>
							<div class="col-9">
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="vitae" v-model="documentos.vitae"/>
											<span style="margin-right:15px;"></span>
											Curriculum Vitae
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg" >
											<input type="checkbox" id="ine" v-model="documentos.ine"/>
											<span style="margin-right:15px;"></span>
											INE
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="nss" v-model="documentos.nss"/>
											<span style="margin-right:15px;"></span>
											NSS
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="infonavit" v-model="documentos.infonavit"/>
											<span style="margin-right:15px;"></span>
											INFONAVIT
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="curp" v-model="documentos.curp"/>
											<span style="margin-right:15px;"></span>
											CURP
										</label>
									</div>
									<div class="form-group" style="margin-bottom: 4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="rfc" v-model="documentos.rfc"/>
											<span style="margin-right:15px;"></span>
											RFC
										</label>
									</div>
									<div class="form-group" style="margin-bottom:4px">
										<label class="checkbox checkbox-lg">
											<input type="checkbox" id="anteced" v-model="documentos.anteced"/>
											<span style="margin-right:15px;"></span>
											COMPROBACION DE ANTECEDENTES
										</label>
									</div>	
							</div>
            </div>
            <div>
              <label class="form-control-label mr-3 row text-xl" for="input-nombre">Acividades por hacer:</label>
              <label class="row" v-html="actividades"></label>
					</div>
        </div>
      </div>
    </div>
  </div>

 
<!-- End Modal -->
</div>
<?= $_REQUEST['id_empleado'] ? '<script>var id_empleado = '.$_REQUEST['id_empleado'].'</script>' : '<script>var id_empleado = "" </script>'?>
<?= $_REQUEST['id_empleado2'] ? '<script>var id_empleado2 = '.$_REQUEST['id_empleado2'].'</script>' : '<script>var id_empleado2 = "" </script>'?>
