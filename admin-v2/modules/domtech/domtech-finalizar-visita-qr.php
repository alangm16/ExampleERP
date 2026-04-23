<!--begin::Content  -->
<div class="content d-flex flex-column flex-column-fluid" id="vue-content" v-cloak>
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid fixed-top" id="rv_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Details-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">
                    Finalizar visita
                </h5>
                <!--end::Title-->
            </div>
            <!--end::Details-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--end::Subheader-->
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid mobile-space-top">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Card-->
            <div class="card card-custom" style="height: 100%;">
                <!--begin::Card body-->
                <div class="card-body d-flex align-items-center">
                    <form class="form w-100" id="rv_form">
                        <!--begin::Row-->
                        <div class="row justify-content-center">
                            <div class="col-xl-10 my-2">
                                <div class="form-group row">
                                    <label class="col-form-label col-12 col-md-12 text-lg-left text-left">Escanea el código QR de la visita.</label>
                                    <div class="col-12 col-md-12">
                                        <input id="inputLinkQR" v-model.trim="link_qr" class="form-control form-control-lg form-control-solid" type="text" placeholder="Link QR" autofocus @input="filtrarEntrada($event)">
                                    </div>
                                </div>
                                <div class="form-group row d-flex justify-content-end">
                                    <label class="col-form-label">Restringir visitante</label>
                                    <div class="col-1">
                                        <span class="switch switch-primary">
                                            <label>
                                                <input v-model="restringir" @click="autofocusFunc()" type="checkbox" checked="checked" name="select"/>
                                                <span></span>
                                            </label>
                                        </span>
                                    </div>                                    
                                </div>
                                <div style="justify-content: center; display: flex;">
                                    <button class="form-control btn btn-primary col-4" @click="checkFolio">Finalizar</button>
                                </div>
                                <!-- <div class="align-items-center"  style="text-align:end;" >
                                    <button type="button" class="btn btn-primary font-weight-bold btn-sm" @click="" style="text-align: center; float:none; position:relative;">
                                        <i class="fas fa-save"></i>
                                        Finalizar
                                    </button>
                                </div> -->
                            </div>
                        </div>
                        <!--end::Row-->
                    </form>
                </div>
                <!--begin::Card body-->
            </div>
            <!--end::Card-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>
<!--end::Content-->