<link href="assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
<style>
    .static-container {
        position: sticky;
        top: 0;
        z-index: 100;
        background-color: #fff;
        padding: 5px;
        margin-bottom: 5px;
    }

    .dropdown-menu {
        max-height: 300px;
        overflow-y: auto;
        position: relative;
    }

    .selected-items-box {
        height: 150px;
        overflow-y: auto;
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 5px;
    }
</style>
<div class="content d-flex flex-column flex-column-fluid" id="vue-content">
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Promociones y Descuentos</h5>
            </div>
            <!--end::Info-->
            <div class="d-flex">
                <button class="btn btn-outline-success btn-sm mr-2" @click="guardarPromocionCompleta()" 
                data-toggle="tooltip" data-placement="top" data-original-title="Guardar">
                    Guardar Promoción
                </button>
            </div>
        </div>
    </div>
    <!--begin::Entry-->
    <div class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 15px;">
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container" v-cloak>
                <!--begin::Card-->
                <div class="card card-custom">
                    <!--begin::Card header-->
                    <div class="card-header card-header-tabs-line nav-tabs-line-3x">
                        <!--begin::Toolbar-->
                        <div class="card-toolbar">
                            <ul class="nav nav-tabs nav-bold nav-tabs-line nav-tabs-line-3x">
                                <!--begin::Item-->
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" data-toggle="tab" href="#datos_del_usuario">
                                        <span class="nav-text font-size-lg">Promociones y Descuentos</span>
                                    </a>
                                </li>
                                <!--end::Item-->
                            </ul>
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card header-->
                    <div>
                        <div class="card-body">
                            <div class="col-12 mt-10 p-10 rounded border">
                                    <h3>Producto(s) Base:</h3>
                                    <div class="row justify-content-center">
                                        <div class="col-5" style="padding-top: 10px;">
                                            <div class="dropdown" style="width: 80%;">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 100%; height: 45px;">
                                                    Selecciona Productos
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="padding-top: 0; width: 100%;">
                                                    <div class="static-container">
                                                        <input type="text" v-model="searchPrductosParticipantes" placeholder="Buscar producto..." class="form-control mb-2" />
                                                    </div>
                                                    <div class="dropdown-item d-flex align-items-center">
                                                        <input type="checkbox" id="selectAllProductos" v-model="selectAllProductos" @change="toggleAllProductos" style="margin-right: 5px;" />
                                                        <label class="col-form-label text-lg-right text-left" for="selectAllProductos">TODOS LOS PRODUCTOS</label>
                                                    </div>
                                                    <div v-for="productoParticipante in filteredProductosParticipantes" :key="productoParticipante.ICLAVE" class="dropdown-item d-flex align-items-center">
                                                        <input type="checkbox" :id="productoParticipante.ICLAVE" :value="productoParticipante.ICLAVE" v-model="selectedproductosParticipantes" @change="refreshAllProductos" style="margin-right: 5px;" />
                                                        <label class="col-form-label text-lg-right text-left" :for="productoParticipante.ICLAVE">{{ productoParticipante.ICLAVE }} - {{productoParticipante.IDESC}}</label>                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <div class="selected-items mt-3">
                                                <h5>Productos seleccionados:</h5>
                                                <div class="selected-items-box">
                                                    <ul>
                                                        <li v-if="selectAllProductos">TODOS LOS PRODUCTOS</li>
                                                        <li v-else v-for="producto in selectedProductosDetails" :key="producto.ICLAVE">
                                                            {{ producto.ICLAVE }} - {{producto.IDESC}}
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mt-10 p-10 rounded border">
                                    <h3>Promoción:</h3>
                                    <div class="d-flex" style="justify-content: center; margin-bottom: 20px">
                                        <div class="form-group row col-3" style="justify-content: center; margin: 0; padding: 0;">
                                            <div class="col-12">
                                                <div class="form-group row align-items-center" style="margin: 0;">
                                                    <div class="d-flex align-items-center">
                                                        <input type="checkbox" id="compraXllevateYaTalPorcientoCheckbox" v-model="compraXllevateYaTalPorcientoCheckboxChecked" name="discountType" style="margin-right: 5px;" @change="resetSelectedPromocion()"/>
                                                        <label class="col-form-label" style="text-align: left; margin: 0;" for="compraXllevateYaTalPorcientoCheckbox">Compra X y llévate X a tal % de Descuento</label>
                                                        <a v-if="compraXllevateYaTalPorcientoCheckboxChecked" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Configurar Promoción" @click="abrirmodal(4)">
                                                            <i class="fa fa-cog"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <!-- <p class="text-lg-left text-danger">Aplica para el mismo producto</p> -->
                                                <select :disabled="!compraXllevateYaTalPorcientoCheckboxChecked" class="custom-select mt-2" style="width: 90%;" v-model="selectedPromocion" data-toggle="tooltip" data-placement="top" data-original-title="Promociones activas">         
                                                    <option :value="null">Promociones activas</option>                                       
                                                    <option v-for="promocion in promosTip4" :value="promocion.ID">{{promocion.DESCRIPCION}}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row col-3" style="justify-content: center; margin: 0;">
                                            <div class="col-12">
                                                <div class="form-group row align-items-center" style="margin: 0;">
                                                    <div class="d-flex align-items-center">
                                                        <input type="checkbox" id="compraXllevateYcheckbox" v-model="compraXllevateYCheckboxChecked" name="discountType" style="margin-right: 5px;" @change="resetSelectedPromocion()"/>
                                                        <label class="col-form-label" for="compraXllevateYcheckbox">Cómprate X y llévate X gratis</label>
                                                        <a v-if="compraXllevateYCheckboxChecked" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2" data-toggle="tooltip" data-placement="top" data-original-title="Confirgurar Promoción" @click="abrirmodal(1)"><i class="fa fa-cog"></i></a>
                                                    </div>
                                                </div>
                                                <!-- <p class="text-lg-left text-danger">Aplica para el mismo producto</p> -->
                                                <select :disabled="!compraXllevateYCheckboxChecked" class="custom-select mt-2" style="width: 90%;" v-model="selectedPromocion" data-toggle="tooltip" data-placement="top" data-original-title="Promociones activas">                      
                                                    <option :value="null">Promociones activas</option>                              
                                                    <option v-for="promocion in promosTip1" :value="promocion.ID">{{promocion.DESCRIPCION}}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row col-3" style="justify-content: center; margin: 0;">
                                            <div class="col-12">
                                                <div class="form-group row align-items-center" style="margin: 0;">
                                                    <div class="d-flex align-items-center">
                                                        <input type="checkbox" id="porcentajecheckbox" v-model="porcentajeCheckboxChecked" name="discountType" style="margin-right: 5px;" @change="resetSelectedPromocion()"/>
                                                        <label class="col-form-label text-left" for="porcentajecheckbox" style="margin: 0;">Porcentaje de Descuento</label>
                                                        <a v-if="porcentajeCheckboxChecked" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Configurar Promoción" @click="abrirmodal(2)">
                                                            <i class="fa fa-cog"></i>
                                                        </a>
                                                    </div>                                         
                                                    <select :disabled="!porcentajeCheckboxChecked" class="custom-select mt-2" style="width: 90%;" v-model="selectedPromocion" data-toggle="tooltip" data-placement="top" data-original-title="Promociones activas">         
                                                        <option :value="null">Promociones activas</option>                                       
                                                        <option v-for="promocion in promosTip2" :value="promocion.ID">{{promocion.DESCRIPCION}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row col-3" style="justify-content: center; margin: 0;">
                                            <div class="col-12">
                                                <input type="checkbox" id="productogratischeckbox" v-model="productogratisCheckboxChecked" name="discountType" style="margin-right: 5px;" @change="resetSelectedPromocion()" />
                                                <label class="col-form-label text-left" for="productogratischeckbox" style="margin: 0;">Producto Gratis</label>
                                                <!-- <a v-if="productogratisCheckboxChecked" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon ml-2" data-toggle="tooltip" data-placement="top" data-original-title="Configurar Promoción" @click="abrirmodal(3)">
                                                    <i class="fa fa-cog"></i>
                                                </a>
                                                <select id="promocion3-select" v-model="selectedPromocion" :disabled="!productogratisCheckboxChecked" class="custom-select mt-2" style="width: 100%;">
                                                    <option v-for="promocion in promosTip3" :key="promocion.ID" :value="promocion.ID">
                                                        {{ promocion.DESCRIPCION }}
                                                    </option>
                                                </select> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row justify-content-center">
                                        <div class="col-6" style="margin-left: -150px;">
                                            <div class="form-group row">
                                                <label class="col-form-label col-5 text-lg-right text-left" for="fechaInicio">Fecha de inicio:</label>
                                                <div class="col-7">
                                                    <input v-model="fechaInicio" id="fechaInicio" class="form-control form-control-lg form-control-solid" type="date" required>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-form-label col-5 text-lg-right text-left" for="fechaFinal">Fecha final:</label>
                                                <div class="col-7">
                                                    <input v-model="fechaFinal" id="fechaFinal" class="form-control form-control-lg form-control-solid" type="date" required>
                                                </div>
                                            </div>
                                            <div class="form-group row ">
                                                <label class="col-form-label col-5 text-lg-right text-left" for="descripcion">Días que se repetirá:</label>
                                                <div class="col-7">
                                                    <button type="button" class="btn btn-sm btn-default btn-text-dark-75 btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 100%; height: 45px;">
                                                        Días que se repetirá
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="padding-top: 0; width: 100%;">
                                                        <div class="dropdown-item d-flex align-items-center">
                                                            <input type="checkbox" id="selectAllDias" v-model="selectAllDias" @change="toggleAllDias" style="margin-right: 5px;" />
                                                            <label class="col-form-label text-lg-right text-left" for="selectAllDias">TODOS LOS DIAS</label>
                                                        </div>
                                                        <div class="dropdown-item d-flex align-items-center" v-for="dia in diasSemana" :key="dia.id">
                                                            <input type="checkbox" :id="dia.id" :value="dia.value" v-model="selectedDias" style="margin-right: 5px;" />
                                                            <label class="col-form-label text-lg-right text-left" :for="dia.id">{{ dia.value }}</label>
                                                        </div>
                                                    </div>
                                                    <!-- <input v-model="descripcion" id="descripcion" class="form-control form-control-lg form-control-solid" type="text" placeholder="Días que se repetirá la promoción" required> -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group row">
                                                <label class="col-form-label col-5 text-lg-right text-left" for="descripcion">Descripción:</label>
                                                <div class="col-7">
                                                    <input v-model="descripcion" id="descripcion" class="form-control form-control-lg form-control-solid" type="text" placeholder="Descripción" required>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-form-label col-5 text-lg-right text-left" for="cantidad">Cantidad:</label>
                                                <div class="col-7">
                                                    <!-- <input v-model="cantidad" id="cantidad" class="form-control form-control-lg form-control-solid" type="number" placeholder="Cantidad"> -->
                                                    <select v-model="cantidadSeleccionada" id="cantidad" class="custom-select mt-2" style="width: 100%;">
                                                        <option v-for="numeros in numeroCantidadesPromociones" :key="numeros.id" :value="numeros.value">
                                                            {{ numeros.value }}
                                                        </option>
                                                    </select>
                                                    <p class="text-lg-left text-danger">Cantidad de promociones en una sola venta</p>
                                                </div>
                                                
                                            </div>
                                            <div class="form-group row" v-if="mostrarProductoPromocional">
                                                <label class="col-form-label col-5 text-lg-right text-left" for="cantidad">Producto Promocional:</label>
                                                
                                                    <div class="col-7">
                                                        <div class="dropdown">
                                                            <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 100%; height: 45px;">
                                                                Selecciona Producto
                                                            </button>
                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="padding-top: 0; width: 100%;">
                                                                <div class="static-container">
                                                                    <input type="text" v-model="searchPrductosParticipantes2" placeholder="Buscar producto..." class="form-control mb-2" />
                                                                </div>
                                                                <div v-for="productoParticipante2 in filteredProductosParticipantes2" :key="productoParticipante2.ICLAVE" class="dropdown-item d-flex align-items-center">
                                                                    <input type="radio" :id="productoParticipante2.ICLAVE" :value="productoParticipante2.ICLAVE" v-model="selectedproductosParticipantes2" @change="handleCheckboxChange(productoParticipante2.ICLAVE)" style="margin-right: 5px;" />
                                                                    <label class="col-form-label text-lg-right text-left" :for="productoParticipante2.ICLAVE">{{ productoParticipante2.ICLAVE }} - {{ productoParticipante2.IDESC }} </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="col-12 mt-10 p-10 rounded border" v-if="mostrarProductoPromocional">
                                    <h3>Producto Promocional:</h3>
                                    <div class="row justify-content-center">
                                        <div class="col-5" style="padding-top: 10px;">
                                            <div class="dropdown" style="width: 80%;">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 100%; height: 45px;">
                                                    Selecciona Producto
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="padding-top: 0; width: 100%;">
                                                    <div class="static-container">
                                                        <input type="text" v-model="searchPrductosParticipantes2" placeholder="Buscar producto..." class="form-control mb-2" />
                                                    </div>
                                                    <div v-for="productoParticipante2 in filteredProductosParticipantes2" :key="productoParticipante2.ICLAVE" class="dropdown-item d-flex align-items-center">
                                                        <input type="radio" :id="productoParticipante2.ICLAVE" :value="productoParticipante2.ICLAVE" v-model="selectedproductosParticipantes2" @change="handleCheckboxChange(productoParticipante2.ICLAVE)" style="margin-right: 5px;" />
                                                        <label class="col-form-label text-lg-right text-left" :for="productoParticipante2.ICLAVE">{{ productoParticipante2.ICLAVE }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <div class="selected-items mt-3">
                                                <h5>Producto seleccionado:</h5>
                                                <div class="selected-items-box">
                                                    <ul>
                                                        <li v-else v-for="producto in selectedProductosDetails2" :key=" .ICLAVE">
                                                            {{ producto.ICLAVE }}
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                                <div class="col-12 mt-10 p-10 rounded border">
                                    <h3>Sucursal:</h3>
                                    <div class="row justify-content-center">
                                        <div class="col-5" style="padding-top: 10px;">
                                            <div class="dropdown" style="width: 80%;">
                                                <button type="button" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 100%; height: 45px;">
                                                    Selecciona la sucursal
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="padding-top: 0; width: 100%;">
                                                    <div class="static-container">
                                                        <input type="text" v-model="searchSucursales" placeholder="Buscar sucursal..." class="form-control mb-2" />
                                                    </div>
                                                    <div class="dropdown-item d-flex align-items-center">
                                                        <input type="checkbox" id="selectAllSucursales" v-model="selectAllSucursales" @change="toggleAllSucursales" style="margin-right: 5px;" />
                                                        <label class="col-form-label text-lg-right text-left" for="selectAllSucursales">TODAS LAS SUCURSALES</label>
                                                    </div>
                                                    <div v-for="sucursal in filteredSucursales" :key="sucursal.TCLAVE" class="dropdown-item d-flex align-items-center">
                                                        <input type="checkbox" :id="sucursal.TCLAVE" :value="sucursal.TCLAVE" v-model="selectedSucursales" @change="refreshAllSucursales" style="margin-right: 5px;" />
                                                        <label class="col-form-label text-lg-right text-left" :for="sucursal.TCLAVE">{{ sucursal.TNOMBRE }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <div class="selected-items mt-3">
                                                <h5>Sucursales seleccionadas:</h5>
                                                <div class="selected-items-box">
                                                    <ul>
                                                        <li v-if="selectAllSucursales">TODAS LAS SUCURSALES</li>
                                                        <li v-else v-for="sucursal in selectedSucursalesDetails" :key="sucursal.TCLAVE">
                                                            {{ sucursal.TNOMBRE }}
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                    <div class="modal fade" id="modal-promociones4" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-promociones-label" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modal-promociones4-label">Compra X y llévate X a tal % de Descuento</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <i aria-hidden="true" class="ki ki-close"></i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row" style="justify-content: center;">
                                        <div class="form-group row col-6">
                                            <label class="col-form-label col-3 text-lg-right text-left" for="x">
                                                <h3>X</h3>
                                            </label>
                                            <div class="col-9">
                                                <input class="form-control form-control-lg form-control-solid" v-model="valorX" type="number" min="0" id="x" placeholder="X" />
                                            </div>
                                        </div>
                                        <div class="form-group row col-6" style="margin-top: -12px;">
                                            <label class="col-form-label col-3 text-lg-right text-left" for="xx">
                                                <h3>X</h3>
                                            </label>
                                            <div class="col-9">
                                                <input class="form-control form-control-lg form-control-solid" v-model="valor2X" type="number" min="0" id="xx" placeholder="X" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-5" style="justify-content: left;">
                                        <label class="col-form-label col-6 text-lg-right text-left" for="porcentajeDeDescuento">
                                                <h3>% de descuento</h3>
                                        </label>
                                        <div class="col-5">
                                            <input class="form-control form-control-lg form-control-solid" v-model="valorPorciento" type="number" id="porcentajeDeDescuento" min="0" placeholder="% de descuento" />
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <button class="btn btn-primary btn-sm" @click="guardarPromocion(4)">GUARDAR</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modal-promociones" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-promociones-label" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modal-promociones-label">Cómprate X y llévate X gratis</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <i aria-hidden="true" class="ki ki-close"></i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row" style="justify-content: center;">
                                        <div class="form-group row col-6">
                                            <label class="col-form-label col-3 text-lg-right text-left" for="x">
                                                <h3>X</h3>
                                            </label>
                                            <div class="col-9">
                                                <input class="form-control form-control-lg form-control-solid" v-model="valorX" type="number" min="0" id="x" placeholder="X" />
                                            </div>
                                        </div>
                                        <div class="form-group row col-6" style="margin-top: -12px; margin-bottom: 12px;">
                                            <label class="col-form-label col-3 text-lg-right text-left" for="x">
                                                <h3>X</h3>
                                            </label>
                                            <div class="col-9">
                                                <input class="form-control form-control-lg form-control-solid" v-model="valorY" type="number" min="0"id="y" placeholder="X" />
                                            </div>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <button class="btn btn-primary btn-sm" @click="guardarPromocion(1)">GUARDAR</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modal-promociones2" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-promociones-label" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modal-promociones-label">Porcentaje de Descuento</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <i aria-hidden="true" class="ki ki-close"></i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row" style="justify-content: center;">
                                        <div class="form-group row" style="justify-content: center;">
                                            <label class="col-form-label text-lg-right text-left" for="porcentaje">
                                                <h3>Descuento</h3>
                                            </label>
                                            <div class="col-9">
                                                <select class="form-control form-control-lg form-control-solid" style="margin-bottom: 20px;" v-model="value" @change="selectDescuento">
                                                    <option disabled value="">Selecciona un descuento</option>
                                                    <option v-for="opcion in opcionesDescuento" :key="opcion" :value="opcion">
                                                        {{ opcion }}%
                                                    </option>
                                                </select>
                                                <div class="row" style="justify-content: center; margin-bottom: 20px;">
                                                    <input class="form-control form-control-lg form-control-solid mt-2" v-model="customValue" @input="inputDescuento" type="text" id="porcentaje" min="0" max="100" placeholder="Otro descuento" style="width: 80%;" />
                                                    <label class="col-form-label text-lg-right text-left" style="margin: 5px 5px;">
                                                        <h2>%</h2>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <button class="btn btn-primary btn-sm" @click="guardarPromocion(2)">GUARDAR</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modal-promociones3" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-promociones-label" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modal-promociones-label">Producto Gratis</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <i aria-hidden="true" class="ki ki-close"></i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row" style="justify-content:center;">
                                        <div class="form-group row" style="justify-content: center; width: 100%;">
                                            <div style="width: 80%; margin-left: 5px;">
                                                <select id="producto-select" v-model="selectedProducto" class="custom-select" style="width: 100%;">
                                                    <option v-for="producto in productos" :key="producto.ICLAVE" :value="producto.ICLAVE">
                                                        {{ producto.IDESC }} - {{ producto.IUNIDAD }}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <button class="btn btn-primary btn-sm" @click="guardarPromocion(3)">GUARDAR</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
</div>

<?= 
	$_REQUEST['id_promo'] ? '
	<script>var id_promo = "'.$_REQUEST['id_promo'].'"</script>' : '
	<script>var id_promo = null; </script>'
?>