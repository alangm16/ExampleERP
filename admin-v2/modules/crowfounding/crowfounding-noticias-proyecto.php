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
                    Noticias
                </h5>
                <!--begin::Separator-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-5 bg-gray-200"></div>
                <!--end::Separator-->
                <!--begin::Search Form-->
                <div class="d-flex align-items-center" id="kt_subheader_search">
                    <span class="text-dark-50 font-weight-bold" id="kt_subheader_total">{{proyecto.NOMBRE}}</span>
                </div>
                <!--end::Search Form-->
            </div>
            <!--end::Info-->
            <!--begin::Toolbar-->
            <div class="d-flex align-items-center">
                <a class="btn btn-primary btn-sm" v-bind:href="website_link_proyecto" target="_blank">
                    <i class="flaticon2-website"></i>
                    Ver en sitio
                </a>
                <button type="button" class="btn btn-primary font-weight-bold btn-sm ml-2" v-on:click="show_modal_nuevo_noticia('insertar');">
                    <i class="fas fa-plus"></i>
                    Nueva noticia
                </button>
            </div>
            <!--end::Toolbar-->
        </div>
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid flex-column">
        <div id="clevercloud-loanding">
            <img src="assets/images/clevercloud-loader.gif" alt="">
        </div>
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
                                <a class="nav-link" href="./?view=crowfounding-editar-proyecto&menu=crowfounding-editar-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="flaticon-edit-1"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Datos generales</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-fotos-proyecto&menu=crowfounding-fotos-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="far fa-images"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Galería de Fotos</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-inversionistas-proyecto&menu=crowfounding-inversionistas-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fas fa-tags"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Inversionistas</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-archivos-proyecto&menu=crowfounding-archivos-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="far fa-file-alt"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Archivos</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link active" href="#noticias">
                                    <span class="nav-icon">
                                        <i class="fas fa-newspaper"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Noticias</span>
                                </a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-analisis-proyecto&menu=crowfounding-analisis-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Análisis</span>
                                </a>
                            </li>
                            <!--end::Item-->
							<!--begin::Item-->
                            <li class="nav-item mr-3">
                                <a class="nav-link" href="./?view=crowfounding-detalles-proyecto&menu=crowfounding-detalles-proyecto&id=<?= $_REQUEST['id']; ?>">
                                    <span class="nav-icon">
                                        <i class="fa fa-edit"></i>
                                    </span>
                                    <span class="nav-text font-size-lg">Detalles</span>
                                </a>
                            </li>
                            <!--end::Item-->
                        </ul>
                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Card header-->
                <div class="tab-content">
                    <!--begin::Tab-->
                    <div class="tab-pane show active px-7" id="noticias" role="tabpanel">
                        <div class="card-body">
                            <!--begin::Container-->
                            <div class="container">
                                <!--begin::Timeline-->
                                <div class="timeline timeline-1">
                                    <div class="timeline-items">
                                        <div class="timeline-item mb-4" v-for="(noticia, index) in noticias" style="border-bottom: 1px dashed #e2e2e2;">
                                            <div class="timeline-media">
                                                <!-- <div class="timeline-media" style="height: 70px; width: 70px;background-image: url('https://dev.clevertechnology.com.mx/demo/clevercloud/repo/public/298a32b….jpg');background-position: center center;background-size: cover;background-repeat: no-repeat;border-radius: 10%;"> -->
                                                <img alt="Imagen noticia" :src="[noticia.IMAGEN ? '<?= GLOBAL_PUBLIC_REPO ?>/' + noticia.IMAGEN : 'assets/media/clever/no-image.png']" style="width: 48px; height: 48px; border-radius: 100%;">
                                            </div>
                                            <div class="timeline-content">
                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <div class="mr-2">
                                                        <a href="#" class="text-dark-75 text-hover-primary font-weight-bold">{{noticia.TITULO}}</a>
                                                        <span class="text-muted d-block">{{noticia.DESCRIPCION}}</span>
                                                        <!-- <span class="label label-light-success font-weight-bolder label-inline ml-2">new</span> -->
                                                    </div>
                                                    <div class="dropdown " data-toggle="tooltip" title="" data-placement="top" data-original-title="Editar noticia" style="text-align: end; display: block; margin: 0 0 0 auto;">
                                                        <a v-on:click="show_modal_nuevo_noticia('editar', noticia.ID);" class="btn btn-link-primary btn-hover-link-primary btn-sm btn-icon mr-2">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </div>
                                                    <div class="dropdown ml-2" data-toggle="tooltip" title="" data-placement="top" data-original-title="Eliminar noticia">
                                                        <a v-on:click="eliminar_noticia(noticia.ID);" class="btn btn-link-danger btn-hover-link-danger btn-sm btn-icon mr-2">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="separator separator-dashed my-20"></div>
                                        </div>
                                    </div>
                                </div>
                                <!--end::Timeline-->
                            </div>
                            <!--end::Container-->
                        </div>
                    </div>
                    <!--end::Tab-->
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
    <!--end::Entry-->
    <div class="modal fade" id="modal-nuevo-noticia" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modal-nuevo-noticia-label" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-nuevo-noticia-label">Agregar / Editar icono</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-form-label col-3 text-left">Imagen</label>
                        <div class="col-9">
                            <div class="image-input image-input-outline" id="imagen" style="background-image: url(assets/media/clever/no-image.png)">
                                <div class="image-input-wrapper" id="image-wrapper"></div>
                                <label @click="button_quitar_imagen = false" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Cambiar imagen">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="imagen" accept=".png, .jpg, .jpeg">
                                    <input type="hidden" name="imagen_remove">
                                </label>
                                <span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
                                    <i class="ki ki-bold-close icon-xs text-muted"></i>
                                </span>
                                <span @click="button_quitar_imagen = true" class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Eliminar imagen">
                                    <i class="ki ki-bold-close icon-xs text-muted"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label" for="titulo">Título: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <input v-model.trim="noticia_a_editar.TITULO" class="form-control" type="text" id="titulo">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label" for="fecha_creacion">Fecha: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <input v-model.trim="noticia_a_editar.FECHA_CREACION" class="form-control" type="date" id="titulo">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-3 col-form-label" for="descripcion">Descripción: </label>
                        <div class="col-9">
                            <div class="input-group">
                                <textarea v-model.trim="noticia_a_editar.DESCRIPCION" class="form-control" type="text" id="titulo" placeholder="Máximo 300 carácteres" rows="5">
                                </textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="modal-nuevo-noticia-boton" type="button" class="btn btn-primary" v-on:click="guardar_noticia()">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>