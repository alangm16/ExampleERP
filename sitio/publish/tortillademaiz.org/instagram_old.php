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

<style type="text/css">
	.instagram-media.instagram-media-rendered{
		min-width: 225px !important;
	}
</style>

<div class="insta-feed main-content main-content" style="padding-bottom: 5px;">
	<p class="text-uppercase"><img src="<?php echo $ref_rel; ?>assets/images/redes_sociales/instagram.png" style="width:33px;height:33px;margin-top: -5px;margin-left:20px;"> SÍGUENOS EN<a href="https://www.instagram.com/fundaciontortilla/"> INSTAGRAM</a></p>
	<div id="footer-instagram" class="footer-insta" style="margin-bottom:0px;">
		<?php 
		foreach ($instagram as $key => $value) {
			echo '  <div class="item" id="item-instagram">
						<div class="single-instagram">
							<a href="'.$value["INSTAGRAM_LINK"].'" target="_blank">
								<blockquote class="instagram-media" data-instgrm-permalink="'.$instagram[$key]["INSTAGRAM_LINK"].'?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14" style="max-width:540px; min-width:225px; padding:0; width:99.375%; width:-webkit-calc(100% - 20px); width:calc(100% - 2px);  position: relative; top: -60px;"></blockquote>
							</a>
							<div class="insta-overlay">
								<div class="insta-meta">
									<div class="insta-meta">
										<p style="color: white;">Ver foto</p>
									</div>
								</div>
							</div>
							<a href="'.$value["INSTAGRAM_LINK"].'" target="_blank" class="insta-link"></a>
						</div>
					</div>';
		}
		 ?>
	</div>
	<script async src="//www.instagram.com/embed.js"></script>
</div>