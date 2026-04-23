<div id="vue-search" class="subheader py-2 py-lg-4 subheader-solid">
  <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
    <div class="d-flex align-items-center flex-wrap mr-2">
      <h6 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Productos</h6>
      <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-2 bg-gray-200"></div>
      <div class="d-flex align-items-center">
        <div class="ml-5" style="width: 245px;">
          <div class="input-group input-group-sm">
            <input type="text" placeholder="Buscar productos" class="form-control">
            <div class="input-group-append">
              <span class="input-group-text">
                <i class="la la-search"></i>
              </span>
            </div>
          </div>
        </div>
        <div class="ml-2 btn-group">
          <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-light-primary font-weight-bold btn-sm dropdown-toggle">
            <i class="fas fa-filter icon-sm"></i> Filtros </button>
          <div class="dropdown-menu dropdown-menu-lg" style="min-width: 35vw;">
            <form class="px-8 py-8 ng-pristine ng-valid">
              <div class="row">
                <div class="col-6">
                  <div class="form-group">
                    <label>Elige una categoria</label>
                    <br>
                    <select id="selectCategoria" data-var-name="categoria" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona una categoria" class="form-control form-control-sm form-control-solid select2-hidden-accessible" data-select2-id="selectCategoria" tabindex="-1" aria-hidden="true">
                      <option value="" data-select2-id="2">Todos las categorias</option>
                      <option value="28">ABRASIVOS (ABR)</option>
                      <option value="32">ACCESORIOS (ACC)</option>
                      <option value="29">ADHESIVOS (ADH)</option>
                      <option value="61">ALU-RACK (ARACK)</option>
                      <option value="27">APAREJOS (APA)</option>
                      <option value="26">BARNICES (BAR)</option>
                      <option value="60">CASCOS (CAS)</option>
                      <option value="63">ENCICLOPEDIAS (ENCI)</option>
                      <option value="33">GENERAL (GEN)</option>
                      <option value="34">GENERAL (GEN)</option>
                      <option value="30">HERRAMIENTAS (HER)</option>
                      <option value="59">LIBROS (LIB)</option>
                      <option value="62">LIBROS Y REVISTAS (LIB_REV)</option>
                      <option value="25">PINTURAS (PIN)</option>
                      <option value="31">PREPARACIÓN (PRE)</option>
                    </select>
                    <span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="1" style="width: auto;">
                      <span class="selection">
                        <span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-selectCategoria-container">
                          <span class="select2-selection__rendered" id="select2-selectCategoria-container" role="textbox" aria-readonly="true" title="Todos las categorias">Todos las categorias</span>
                          <span class="select2-selection__arrow" role="presentation">
                            <b role="presentation"></b>
                          </span>
                        </span>
                      </span>
                      <span class="dropdown-wrapper" aria-hidden="true"></span>
                    </span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="form-group">
                    <label>Elige un almacén</label>
                    <br>
                    <select id="selectAlmacen" data-var-name="almacen" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un almacén" class="form-control form-control-sm form-control-solid select2-hidden-accessible" data-select2-id="selectAlmacen" tabindex="-1" aria-hidden="true">
                      <option value="" data-select2-id="4">Todos los almacenes</option>
                      <option value="3">Almacén central (AMC)</option>
                      <option value="6">Camioneta Alejandro (CAL)</option>
                      <option value="7">Camioneta Gerardo (CGE)</option>
                      <option value="8">Camioneta Iván (CIV)</option>
                      <option value="5">Camioneta Jacobo (CJA)</option>
                      <option value="9">Camioneta Jesús (CJE)</option>
                      <option value="4">Tienda punto de venta (TPV)</option>
                    </select>
                    <span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="3" style="width: auto;">
                      <span class="selection">
                        <span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-selectAlmacen-container">
                          <span class="select2-selection__rendered" id="select2-selectAlmacen-container" role="textbox" aria-readonly="true" title="Todos los almacenes">Todos los almacenes</span>
                          <span class="select2-selection__arrow" role="presentation">
                            <b role="presentation"></b>
                          </span>
                        </span>
                      </span>
                      <span class="dropdown-wrapper" aria-hidden="true"></span>
                    </span>
                  </div>
                </div>
                <div class="dropdown-divider col-12 mb-6"></div>
                <div class="col-6">
                  <div class="form-group">
                    <label>Elige un proveedor</label>
                    <br>
                    <select id="selectProveedor" data-var-name="proveedor" data-toggle="tooltip" data-placement="top" data-original-title="Selecciona un proveedor" class="form-control form-control-sm form-control-solid select2-hidden-accessible" data-select2-id="selectProveedor" tabindex="-1" aria-hidden="true">
                      <option value="" data-select2-id="6">Todos los proveedores</option>
                      <option value="90">ABRASIVOS Y CONVERSIONES IDEAL (ABR)</option>
                      <option value="89">ALTA TECNOLOGIA (ALT)</option>
                      <option value="98">ARMANDO GARLOPAS (ARM)</option>
                      <option value="100">AZELIS (AZE)</option>
                      <option value="106">BCCO (BCC)</option>
                      <option value="116">CAJAS (CAJ)</option>
                      <option value="91">CENSA INDSTRIAL (CEN)</option>
                      <option value="123">Challenger Interno (CHL)</option>
                      <option value="110">CHARLOTE CHEMICAL (CHA)</option>
                      <option value="108">CMP (CMP)</option>
                      <option value="86">CRISTAL Y LAVIZA (CRI)</option>
                      <option value="102">DIQUIMEX (DIX)</option>
                      <option value="101">DIQUISA (DIQ)</option>
                      <option value="121">ECONOENVASES (ECO)</option>
                      <option value="118">EQUIELSA (EQU)</option>
                      <option value="111">ESPECIALPY CHEMICAL (ESP)</option>
                      <option value="117">ETIQUETADORA (ETI)</option>
                      <option value="92">JAVA DE MEXICO (JAV)</option>
                      <option value="105">MOMFEL (MOM)</option>
                      <option value="88">MR ABRASIVOS (MRA)</option>
                      <option value="114">OMYA (OMY)</option>
                      <option value="93">POSHTECA (POS)</option>
                      <option value="115">POSSHEL (POH)</option>
                      <option value="120">PROINSA (PRO)</option>
                      <option value="107">PYOSA (PYO)</option>
                      <option value="109">QUIMICA RANA (QUI)</option>
                      <option value="119">QUIMICA SULTANA (QUS)</option>
                      <option value="122">REPRESENTACIONES MANRIQUEZ (REP)</option>
                      <option value="85">ROBERLO (ROB)</option>
                      <option value="94">ROTO CRISTALES (ROT)</option>
                      <option value="95">ROTO CRISTALES (RO2)</option>
                      <option value="99">RUYOLA EMPAQUES Y PRODUCTOS DE LIMPIEZA (RUY)</option>
                      <option value="103">SOLQUIM (SOL)</option>
                      <option value="112">SUN CHEMICAL (SUN)</option>
                      <option value="96">THE OEM PLACE (THE)</option>
                      <option value="87">TRAPO INDUSTRIAL (TRA)</option>
                      <option value="113">TRIMOSA (TRI)</option>
                      <option value="104">UNIVAR (UNI)</option>
                      <option value="97">VALMEX (VAL)</option>
                    </select>
                    <span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="5" style="width: auto;">
                      <span class="selection">
                        <span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-selectProveedor-container">
                          <span class="select2-selection__rendered" id="select2-selectProveedor-container" role="textbox" aria-readonly="true" title="Todos los proveedores">Todos los proveedores</span>
                          <span class="select2-selection__arrow" role="presentation">
                            <b role="presentation"></b>
                          </span>
                        </span>
                      </span>
                      <span class="dropdown-wrapper" aria-hidden="true"></span>
                    </span>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
        <a class="btn btn-primary btn-sm font-weight-bold btn-hover-bg-default ml-3" contenteditable="false" style="cursor: pointer;"> Buscar </a>
      </div>
      <span id="kt_subheader_total" class="text-dark-50 font-weight-bold ml-5">776 resultados</span>
    </div>
    <div class="d-flex align-items-center">
      <a data-toggle="tooltip" data-placement="top" data-original-title="Elige un almacén y da clic aquí para descargar su inventario" class="btn btn-light-primary btn-icon font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;">
        <i class="fas fa-download"></i>  
      </a>
      <a data-toggle="tooltip" data-placement="top" data-original-title="Nuevo producto" class="btn btn-primary font-weight-bold btn-sm px-4 font-size-base ml-2" contenteditable="false" style="cursor: pointer;"> Nuevo producto </a>
    </div>
  </div>
</div>
<div id="vue-content" class="content d-flex flex-column flex-column-fluid" style="padding: 0px; position: relative; top: 5px;">
  <div class="d-flex flex-column-fluid">
    <div class="container-fluid">
      <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-1 pb-0" style="padding: 0.5em;">
          <div class="card-body table-responsive">
            <table id="datatable-productos" class="table table-separate table-head-custom table-checkable">
              <thead>
                <tr>
                  <th>Producto</th>
                  <th>Proveedor</th>
                  <th>Almacén</th>
                  <th>Existencias</th>
                  <th style="text-align: center;">Precio</th>
                  <th>Costo</th>
                  <th>Margen</th>
                  <th>Categoría</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">El mundo del saber</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">978-4-567890-12-15</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> ENCI </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">El alquimista v2</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">1654645</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> LIB_REV </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">ALU-RACK Negro. KTM 690 Duke / R (11-). </div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">GPT.04.181.15001/B</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> ARACK </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">El alquimista</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">3268746</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> LIB </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">El perfume</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">548979</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> LIB </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">La sombra del viento</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">34168748974</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> CAS </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">Los pilares de la Tierra</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">231687487684351</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> LIB </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">1984</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">32165487</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> LIB </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">Pedro Páramo</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">32135486789</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> LIB </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">Ficciones</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">32135416874</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> LIB </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">Cien años de soledad</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">54688931</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> LIB </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">Rayuela</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">74123877</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> LIB </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">Pride and Prejudice</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">564645</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> APA </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">Sapiens: De animales a dioses</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">2316489</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> ROBERLO </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">MEDIO PLIEGO LIJA 3M P3000 WETORDRY</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">1998</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Almacén central </div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> 190 </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> $300.00 </td>
                  <td style="text-align: center;"> $150.00 </td>
                  <td style="text-align: center;"> 50.00% </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">CUBETA SHWERIN SECADO RAPIDO</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">CUBETA-SHERWIN</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">CATALIZADOR PARA POLIURETANO DISOLAC 5020122</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">5020122</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">REDUCTOR PARA POLIURETANO DISOLAC</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">5020121</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">POLIURETANO AMARILLO DISOLAC 5020120</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">5020120</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">POLIURETANO VERDE DISOLAC 5020119</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">5020119</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">ESMALTE ACRILICO ROJO</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">EA</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">BROCHA NOBLE 2 1/2"</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">BROCHA-NOBLE-2-1/2"</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">BROCHA NOBLE 2"</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">BROCHA-NOBLE-2"</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">BROCHA NOBLE 1 1/2"</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">BROCHA-NOBLE-1-1/2"</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">BROCHA NOBLE 1"</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">BROCHA-NOBLE-1"</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">BROCHA NOBLE 1/2"</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">BROCHA-NOBLE-1/2"</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">ESMALTE ACRILICO AZUL ORGANICO CHALLENGER GL</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">ESMALTE-CHALLENGER-AZUL-ORGANICO</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">DISOLAC PAS 601 NEGRO CONCENTRADO 3.5 LTS</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">60685</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">TIRA CUBITRON EN ROLLO PZ P120</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">34447</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">TIRA CUBITRON EN ROLLO PZ P80</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">34442</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">FIBRA GRIS SCOTCH-BRITE 3M</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">64935</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">SHER GLASS 1 LT SHERWIN WILLIAMS</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">339800.41</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">PRIMER ANTICORROSIVO CROMATO DE ZINC SHERWIN WILLIAMS 3.785 LT</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">309080.51</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">PISTOLA KATANA IWATA 1.3 MM</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">KATANA-13C</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">PLIEGO LIJA WETORDRY 9 X 11" P320 3M</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">2040</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">PLIEGO LIJA WETORDRY 9 X 11" P800 3M</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">51131020351</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">TIRA LIJA P320 FANDELI</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">799592735246</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">TIRA LIJA P220 FANDELI</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">799592735222</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">TIRA LIJA P120 FANDELI</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">799592735192</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">PISTOLA CALAFATEO WURTH</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">CALAFATEO-WURTH</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">DTM BLANCO CHALLENGER GL</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">DTM-BLANCO</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">LIGANTE PUR 800-G POLIURETANO DISOLAC CUBETA 20 LTS</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">PUR-800-G-DISOLAC</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">PAS 201 DISOLAC AMARILLO VERDOSO 1 LT</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">PAS-201-DISOLAC</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">PAS 302 DISOLAC TONER VERDE HELIO ROBERLO 1 LT</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">PAS-302-DISOLAC</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">PAS 200 AMARILLO HELIO ROBERLO 3.5 LTS</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">PAS-200-DISOLAC</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">CUBETA FONDO UNIVERSAL BLANCO CHALLENGER</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">CUBETA-FONDO-BLANCO</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">SECADO RAPIDO AZUL GL</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">SECADO-RAPIDO-AZUL-GL</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">SECADO RAPIDO ROJO BERMELLON GL</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">SECADO-RAPIDO-ROJO-BERMELLON-GL</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">BASE MATE UNIVERSAL EXCELO</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">31211515-MATE</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
                <tr role="row" class="odd">
                  <td>
                    <span style="width: 250px;">
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-40 symbol-light-primary flex-shrink-0">
                          <img src="assets/media/clever/no-image.png" alt="photo">
                        </div>
                        <div class="ml-4">
                          <div class="text-dark-75 font-size-lg mb-0">SHERTRUCK ESMALTE POLIURETANO AMARILLO LIMON</div>
                          <a href="#" class="text-muted font-weight-bold text-hover-primary">31211515</a>
                        </div>
                      </div>
                    </span>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"> Challenger Interno </div>
                  </td>
                  <td>
                    <div class="font-weight-bold text-muted"></div>
                  </td>
                  <td style="text-align: center;">
                    <div class="font-weight-bolder font-size-lg mb-0"> - </div>
                  </td>
                  <td class="font-weight-bolder font-size-lg" style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td style="text-align: center;"> - </td>
                  <td>
                    <span class="label label-inline label-light-success font-weight-bold"> GEN </span>
                  </td>
                  <td>
                    <div class="btn-group dropdown">
                      <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn btn-sm btn-default btn-text-primary btn-hover-primary mr-2 dropdown-toggle"> Opciones </button>
                      <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                        <a class="dropdown-item">Perfil</a>
                        <a class="dropdown-item">Entrada</a>
                        <a class="dropdown-item">Editar</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item">Eliminar</a>
                      </div>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center flex-wrap" style="float: right;">
                <div class="d-flex flex-wrap py-2 mr-3">
                  <a class="btn btn-icon btn-sm btn-light mr-2 my-1 disabled">
                    <i class="ki ki-bold-double-arrow-back icon-xs"></i>
                  </a>
                  <a class="btn btn-sm btn-light mr-2 my-1 disabled">
                    <i class="ki ki-bold-arrow-back icon-xs"></i> Anterior </a>
                  <span class="text-muted ml-20 mr-20 mt-5">Página 1 de 16</span>
                  <a class="btn btn-sm btn-light mr-2 my-1"> Siguiente <i class="ki ki-bold-arrow-next icon-xs"></i>
                  </a>
                  <a class="btn btn-icon btn-sm btn-light mr-2 my-1">
                    <i class="ki ki-bold-double-arrow-next icon-xs"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div style="display: none !important;">
            <table id="tabla-inventario" data-cols-width="30,35,35,20,50,14,15" class="table">
              <thead class="thead">
                <tr>
                  <th data-exclude="false" scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">ALMACEN</th>
                  <th data-exclude="false" scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">PROVEEDOR</th>
                  <th data-exclude="false" scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">CATEGORIA</th>
                  <th scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">SKU</th>
                  <th scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">PRODUCTO</th>
                  <th scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">PRECIO</th>
                  <th scope="col" data-a-h="center" data-a-wrap="true" class="now-wrap-th text-center">EXISTENCIAS</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <form id="form-operaciones-externas" method="POST" action="" style="display: none;" class="ng-pristine ng-valid">
    <input type="hidden" id="id_producto" name="id_producto" value="" autocomplete="off">
  </form>
</div>