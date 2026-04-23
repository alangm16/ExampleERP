<?php
	if($NOTIFICACIONES->alert_fijo->response === "success") {
?>
<!--begin::Footer-->
<div class="footer bg-info py-4 d-flex flex-lg-column" id="kt_footer" style="margin-top: 3rem;">
	<!--begin::Container-->
	<div class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-center">
		<!--begin::Copyright-->
		<div class="text-white">
			<span class="font-weight-bolder mr-2"><?=$NOTIFICACIONES->alert_fijo->data->TITULO?></span>
		</div>
		<div class="text-white">
			<span class=""><?=$NOTIFICACIONES->alert_fijo->data->DESCRIPCION?></span>
		</div>
		<!--end::Copyright-->
	</div>
	<!--end::Container-->
</div>
<!--end::Footer-->
<?php
    }
?>
<!--begin::Footer-->
<div class="footer bg-white py-4 d-flex flex-lg-column" id="kt_footer" <?= $NOTIFICACIONES->alert_fijo->response !== "success" ? 'style="margin-top: 3rem;"' : '' ?> >
	<!--begin::Container-->
	<div class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-between">
		<!--begin::Copyright-->
		<div class="text-dark order-2 order-md-1">
			<span class="text-muted font-weight-bold mr-2">2023 ©</span>
			<a class="text-dark-75 text-hover-primary"><?php echo $text_copyright["NOMBRE_EMPRESA"];?></a>
			<span class="text-muted font-weight-bold mr-2"><?php echo VERSION ?></span>
		</div>
		<!--end::Copyright-->
		<!--begin::Nav-->
		<div class="nav nav-dark">
			<a href="./?view=terminos-y-condiciones" class="nav-link pl-0 pr-5">Términos y condiciones</a>
			<a class="nav-link pl-0 pr-5"> | </a>
			<a href="./?view=aviso-de-privacidad" class="nav-link pl-0 pr-5">Aviso de privacidad</a>
		</div>
		<!--end::Nav-->
	</div>
	<!--end::Container-->
</div>
<!--end::Footer-->