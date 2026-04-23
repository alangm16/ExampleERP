<?php
$id = str_replace("reservacion-", "", $_REQUEST['external_reference']);
/*
$data = json_encode(array(
    'ID' => $id,
    'STATUS' => "pagada"
));
$opts = [
    "http" => [
        "method" => "PUT",
        "header" =>
        "token: " . $token . " \r\n",
        'content'   =>  $data
    ]
];
//var_dump($data);
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver . '/public/golfhub/reservacion/status/', false, $context);
//var_dump($reponse);
*/
echo '<script>var id = "' . $id . '"</script>';
?>
<style>
	body {
		line-height: 1.6;
		color: #333;
		margin: 0;
		padding: 0;
	}

	.content_wrap {
		max-width: 1200px;
		margin: 0 auto;
		padding: 20px;
	}

	.sc_section {
		text-align: center;
	}

	.sc_team_title {
		font-size: 24px;
		margin: 10px 0 20px;
	}

	table {
		width: 75%;
		margin: 0 auto;
		border-collapse: collapse;
	}

	td {
		border: 1px solid #ddd;
		padding: 10px;
		text-align: left;
	}

	thead {
		color: black;
        text-align: center;
	}

	.sc_button {
		display: inline-block;
		padding: 10px 20px;
		color: white;
		text-decoration: none;
		border-radius: 5px;
		margin: 10px;
	}

	/* Estilos para el diálogo de correo electrónico */
	.email-dialog {
		position: fixed;
		top: 0;
		left: 0;
		width: 100%;
		height: 100%;
		background-color: rgba(0, 0, 0, 0.5);
		display: flex;
		justify-content: center;
		align-items: center;
		z-index: 1000;
	}

	.email-dialog-content {
		background-color: white;
		padding: 20px;
		border-radius: 5px;
		width: 300px;
	}

	.email-dialog-content h3 {
		margin-top: 0;
	}

	.email-dialog-content input {
		width: 100%;
		padding: 5px;
		margin-bottom: 10px;
	}

	.email-dialog-content button {
		margin-right: 10px;
	}
</style>

<?php require "./header.php"; ?>

<div class="page_content_wrap page_paddings_no">
    <div class="content">
        <article class="post_item post_item_single page">
            <section class="post_content">
                <div class="content_wrap">
                    <!-- Team section -->
                    <div class="sc_section margin_top_huge">
                        <div align="center">
                            <a href="inicio">
                                <img src="assets/images/LogoHeader.png" width="250">
                            </a>
                        </div>
                        <div class="sc_section_inner">
                            <div class="sc_section_content_wrap">
                                <div id="sc_team_3_wrap" class="sc_team_wrap">
                                    <div id="sc_team_3" class="sc_team sc_team_style_team-4 width_100_per">
                                        <h6 style="text-align: center;" >
                                            Te enviamos a tu correo toda la información de la reservación
                                        </h6>
                                        <!-- <h6 style="text-align: center;" >
                                            Te enviamos a tu correo toda la información de la reservación, presenta este QR al llegar a las instalaciones de Golfhub
                                        </h6> -->
                                        <h6 class="sc_team_title sc_item_title">Te esperamos pronto en Vista al Bosque</h6>
                                        <!-- <div class="sc_section_content_wrap" style="text-align: center;">
                                            <a href="inicio" class="sc_button sc_button_square sc_button_style_filled2 sc_button_size_medium margin_top_null margin_bottom_null">Inicio</a>
                                        </div> -->
                                        <!-- <div class="sc_team_descr sc_item_descr">Puedes seguirnos en nuestras redes sociales y contactarnos por whatsapp</div> -->
                                        <!-- <div class="sc_section_content_wrap" style="text-align: center;">
                                            <a href="https://wa.me/5215519516988/?text=Hola%20buen%20día" target="_blank" class="sc_button sc_button_square sc_button_style_filled2 sc_button_size_medium margin_top_null margin_bottom_null">WhatsApp</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div id="vue-content" style="margin-bottom:50px;">
                                    <div class="row justify-content-center mb-10">
                                        <div class="col">
                                        <div style="display: flex;justify-content: center;margin-bottom: 50px; color: #0C2F43" id="order_review" class="woocommerce-checkout-review-order table-responsive">
                                            <table class="shop_table woocommerce-checkout-review-order-table" style="width: 75%;">
												<thead class="bg-dark text-light text-center" style="color: #0C2F43">
													<tr role="row">
														<th colspan="2">Información General</th>
													</tr>
												</thead>
												<tbody>
                                                    <tr role="row">
														<td tabindex="0">Clave de reserva</td>
														<td>{{reservacion.ID}}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Zona</td>
														<td>{{zonaFormateada()}}</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Horario</td>
														<td>
															{{formatDate()}}
														</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Correo del cliente:</td>
														<td>
															{{cliente.EMAIL}}
														</td>
													</tr>
													<tr role="row">
														<td tabindex="0">Nombre del cliente:</td>
														<td>
															{{cliente.NOMBRE}}
														</td>
													</tr>
													<tr role="now" v-if="reservacion.ZONA == 'driving zone'">
														<td>Bahías:</td>
														<td>
															<div v-for="bahia in bahias" :key="bahia.ID">
																<template v-if="bahia.SERVICIOS && bahia.SERVICIOS.length">
																	<div v-for="servicio in bahia.SERVICIOS" :key="servicio.ID">
																		{{ bahia.NOMBRE }} con {{ servicio.NOMBRE }}: 
																		${{ (parseFloat(bahia.PRECIO) + parseFloat(servicio.PRECIO || servicio.COSTO || 0)).toFixed(2) }} MXN
																	</div>
																</template>
																<template v-else>
																	{{ bahia.NOMBRE }}: ${{ parseFloat(bahia.PRECIO).toFixed(2) }} MXN
																</template>
                									    	</div>
                										</td>
													</tr>
													<tr v-else>
													</tr>
													<tr role="now">
														<td>Total:</td>
														<td>${{reservaTotal}} MXN</td>
													</tr>
												</tbody>
											</table>
                                        </div>
                                        </div>
                                    </div>
                                    <!-- <div align="center" id="qr-golfhub"></div> -->
                                </div>
                                <!-- <div class="sc_section sc_section_block margin_top_small margin_bottom_huge aligncenter">
                                    <div class="sc_section_inner">
                                        <div class="sc_section_content_wrap">
                                            <a href="https://wa.link/ytk1ip" target="_blank" class="sc_button sc_button_square sc_button_style_filled2 sc_button_size_medium margin_top_null margin_bottom_null">WhatsApp</a>
                                            <a href="#" class="sc_button sc_button_square sc_button_style_filled2 sc_button_size_medium margin_top_null margin_bottom_null">Conócenos</a>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- /Team section -->
                </div>
                <!-- Certificates section -->

                <!-- /Certificates section -->
            </section>
        </article>
    </div>
</div>

<?php require "./footer.php"; ?>

<script>
	document.querySelector('body').classList.add('scheme_original');
</script>

<?= $_REQUEST['agradecimiento'] ? '<script>var id = "' . $_REQUEST['agradecimiento'] . '"</script>' : '<script>var agradecimiento = null </script>' ?>

<script src="./assets/js/jquery/jquery.js"></script>
<script src="https://hayageek.github.io/jQuery-Upload-File/4.0.11/jquery.uploadfile.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.6.14/dist/vue.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>