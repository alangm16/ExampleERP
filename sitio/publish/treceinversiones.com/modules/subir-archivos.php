    <style>
        .dropzone {
            border: 2px solid #B79F5B;
        }
    </style>
    <!--====== PAGE TITLE PART START ======-->
    
    <section class="page-title-area bg_cover" style="background-image: url(assets/images/page-title-bg.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-content">
                        <h3 class="title">Carga archivos</h3>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"></a></li>
                                <li class="breadcrumb-item active" aria-current="page"></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== PAGE TITLE PART ENDS ======-->

    <!--====== CONTACT FORM PART START ======-->
    
    <section class="contact-form-area">
        <div class="container" id="subir-archivos">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="section-title text-center">
                        <h3 class="title">Carga de archivos</h3>   
                        <span>Llenar los campos en orden</span>                
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12" style="text-align: center;">
                        <label class="col-form-label">Seleccionar archivo a subir</label>
                            <div class="col-form-label">
                                <div class="radio-inline">
                                    <label class="radio radio-primary">
                                        <input type="radio" name="radios11" v-model="archivo" value="INE" checked="checked"/>
                                        <span></span>
                                        INE
                                    </label>
                                    <label class="radio radio-primary" style="margin-left: 10px;">
                                        <input type="radio" name="radios11" v-model="archivo" value="PASAPORTE"/>
                                        <span></span>
                                        Pasaporte
                                    </label>
                                </div>
                            </div>
                    </div>
                    <div class="col-md-12" v-show="archivo=='INE'"> <h4 class="text-center">INE</h4>
                        <div class="conact-form-item">
                            <div class="row">
                                <!--<div class="col-lg-12 col-md-12">
                                    <div class="input-box mt-20">
                                        <input type="text" placeholder="(1)Código INE" v-model="inversionista.INE" @blur="">
                                    </div>
                                </div>-->
                                <div class="col-lg-12 col-md-12">
                                    <div class="conact-form-item">
                                        <div class="row justify-content-center">
                                          <div class="modal-body">
                                            <div class="row justify-content-center">
                                              <div class="col-md-9">
                                                <button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
                                                <div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_ine">
                                                  <div class="dropzone-msg dz-message needsclick">
                                                    <h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>                                            
                                          </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 text-center">
                                    <button  style="border-radius: 30px;" type="button" id="subir_ine" class="btn btn-secondary btn-aceptar" data-dismiss="modal" v-on:click="" style="background-color: #B79F5B; border-color: #B79F5B;">Aceptar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12" style="margin-left: -1px;" v-show="archivo=='PASAPORTE'">
                        <h4 class="text-center">Pasaporte</h4>
                        <div class="conact-form-item">
                            <div class="row">
                                    <div class="col-lg-12 col-md-12">
                                        <div class="input-box mt-20">
                                            <input  style="border-radius: 30px;" type="text" placeholder="Número de pasaporte" v-model="inversionista.PASAPORTE" @blur="">
                                        </div>
                                    </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="conact-form-item">
                                        <div class="row justify-content-center">
                                          <div class="modal-body">
                                            <div class="row justify-content-center">
                                              <div class="col-md-9">
                                                <button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
                                                <div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_pasaporte">
                                                  <div class="dropzone-msg dz-message needsclick">
                                                    <h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>                                            
                                          </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 text-center">
                                    <button style="border-radius: 30px;" type="button" id="subir_pasaporte" class="btn grey btn-secondary" data-dismiss="modal" v-on:click="" style="background-color: #B79F5B; border-color: #B79F5B;">Aceptar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="conact-form-item">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="input-box mt-20">
                                    <input style="border-radius: 30px;" type="text" placeholder="RFC" v-model="inversionista.RFC">
                                </div>
                                    <p class="form-message">¿No conoces tu RFC? Puedes consultarlo en el <a href="https://www.mi-rfc.com.mx/consulta-rfc-homoclave" target="_blank">sitio web</a></p>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="input-box mt-20">
                                    <input  style="border-radius: 30px;" type="text" placeholder="CURP" v-model="inversionista.CURP">
                                </div>
                                    <p class="form-message">¿No conoces tu CURP? Puedes consultarlo en el sitio web de <a href="https://www.gob.mx/curp/" target="_blank">RENAPO</a></p>
                            </div>
                            <div class="col-md-12 mt-4" > <h4 class="text-center">CONSTANCIA DE SITUACIÓN FISCAL</h4>
                            <div class="conact-form-item">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12">
                                        <div class="conact-form-item">
                                            <div class="row justify-content-center">
                                            <div class="modal-body">
                                                <div class="row justify-content-center">
                                                <div class="col-md-9">
                                                    <button id="clear-dropzone" class="btn btn-danger mb-1 d-none"><i class="ft-trash"></i>Clear Dropzone</button>
                                                    <div class="dropzone dropzone-default dropzone-primary" id="kt_dropzone_constancia_fiscal">
                                                    <div class="dropzone-msg dz-message needsclick">
                                                        <h3 class="dropzone-msg-title">Suelta tu archivo aquí o haz clic para cargar.</h3>
                                                    </div>
                                                    </div>
                                                </div>
                                                </div>                                            
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 text-center">
                                        <button type="button" id="subir_constancia_fiscal" class="btn btn-secondary btn-aceptar" data-dismiss="modal" v-on:click="" style="background-color: #B79F5B; border-color: #B79F5B;">Aceptar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                            <div class="col-lg-12">
                                <div class="input-box mt-20 text-center">
                                    <button  style="border-radius: 30px;" class="main-btn" type="submit" @click="guardar_datos()">Siguiente</button>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </section>
<?= $_REQUEST['id'] ? '<script>var id = '.$_REQUEST['id'].'</script>' : '<script>var id = null </script>'?>