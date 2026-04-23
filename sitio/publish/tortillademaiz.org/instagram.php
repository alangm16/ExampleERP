<?php 
	$opts = [
	"http" => [
		"method" => "GET",
		"header" => 
		"token: ".$token." \r\n"
	]
];
$context = stream_context_create($opts);

$reponse = file_get_contents($global_apiserver.'/public/website/instagram/', false, $context);
$instagram = json_decode($reponse, true)["data"];

//var_dump($instagram[0]["INSTAGRAM_LINK"]);


?>



<div class="insta-feed main-content" style="padding-bottom: 55px;">
	<p class="text-uppercase" style="text-align: center;"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/instagram.png" style="width:33px;height:33px;margin-top: -5px;margin-left:20px;"> SÍGUENOS EN<a href="https://www.instagram.com/fundaciontortilla/"> INSTAGRAM</a></p>

	<div id="footer-instagram" class="footer-insta" style="margin-bottom:60px; display:inline; /*max-width: 1920px; max-height:200px; margin-left:auto; margin-right:auto;*/">
		<div class="item" id="item-instagram">
			<div class="single-instagram">
				<a href="https://www.instagram.com/p/CF0gXMlDVVE/" target="_blank">
					<img src="<?= $ref_rel; ?>assets/images/Instagram/1.jpg">
				</a>
				<div class="insta-overlay">
					<div class="insta-meta">
						<div class="insta-meta">
							<p style="color: white;">Ver foto</p>
						</div>
					</div>
				</div>
				<a href="https://www.instagram.com/p/CF0gXMlDVVE" target="_blank" class="insta-link"></a>
			</div>
		</div>

		<div class="item" id="item-instagram">
			<div class="single-instagram">
				<a href="https://www.instagram.com/p/CJHeDrkDxvJ/" target="_blank">
					<img src="<?= $ref_rel; ?>assets/images/Instagram/2.jpg">
				</a>
				<div class="insta-overlay">
					<div class="insta-meta">
						<div class="insta-meta">
							<p style="color: white;">Ver foto</p>
						</div>
					</div>
				</div>
				<a href="https://www.instagram.com/p/CJHeDrkDxvJ/" target="_blank" class="insta-link"></a>
			</div>
		</div>

		<div class="item" id="item-instagram">
			<div class="single-instagram">
				<a href="https://www.instagram.com/p/B8_gUlxjVe_/" target="_blank">
					<img src="<?= $ref_rel; ?>assets/images/Instagram/3.jpg">
				</a>
				<div class="insta-overlay">
					<div class="insta-meta">
						<div class="insta-meta">
							<p style="color: white;">Ver foto</p>
						</div>
					</div>
				</div>
				<a href="https://www.instagram.com/p/B8_gUlxjVe_/" target="_blank" class="insta-link"></a>
			</div>
		</div>

		<div class="item" id="item-instagram">
			<div class="single-instagram">
				<a href="https://www.instagram.com/p/CKpVCjzD5By/" target="_blank">
					<img src="<?= $ref_rel; ?>assets/images/Instagram/4.jpg">
				</a>
				<div class="insta-overlay">
					<div class="insta-meta">
						<div class="insta-meta">
							<p style="color: white;">Ver foto</p>
						</div>
					</div>
				</div>
				<a href="https://www.instagram.com/p/CKpVCjzD5By/" target="_blank" class="insta-link"></a>
			</div>
		</div>

		<div class="item" id="item-instagram">
			<div class="single-instagram">
				<a href="https://www.instagram.com/p/CL5bwbUj6Xk/" target="_blank">
					<img src="<?= $ref_rel; ?>assets/images/Instagram/5.jpg">
				</a>
				<div class="insta-overlay">
					<div class="insta-meta">
						<div class="insta-meta">
							<p style="color: white;">Ver foto</p>
						</div>
					</div>
				</div>
				<a href="https://www.instagram.com/p/CL5bwbUj6Xk/" target="_blank" class="insta-link"></a>
			</div>
		</div>

		<div class="item" id="item-instagram">
			<div class="single-instagram">
				<a href="https://www.instagram.com/p/CAK2X4NDDc7/" target="_blank">
					<img src="<?= $ref_rel; ?>assets/images/Instagram/6.jpg">
				</a>
				<div class="insta-overlay">
					<div class="insta-meta">
						<div class="insta-meta">
							<p style="color: white;">Ver foto</p>
						</div>
					</div>
				</div>
				<a href="https://www.instagram.com/p/CAK2X4NDDc7/" target="_blank" class="insta-link"></a>
			</div>
		</div>
	</div>


</div>

