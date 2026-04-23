<?php
/*
$id = str_replace("reservacion-", "", $_REQUEST['external_reference']);
$data = json_encode(array(
    'ID'=> $id,
    'STATUS'=>"pago pendiente"
));
$opts = [
    "http" => [
      "method" => "PUT",
      "header" => 
      "token: ".$token." \r\n",
      'content'   =>  $data
    ]
];
//var_dump($data);
$context = stream_context_create($opts);
$reponse = file_get_contents($global_apiserver.'/public/golfhub/reservacion/status/', false, $context);
//var_dump($reponse);
*/
?>
                <?php require "./header.php"; ?>
                <div class="page_content_wrap page_paddings_no">
                    <div class="content">
                        <article class="post_item post_item_single page">
                            <section class="post_content">
                                <div class="content_wrap">
                                    <!-- Team section -->
                                    <div class="sc_section margin_top_huge">
                                    
                                        <div class="sc_section_inner">
                                            <div class="sc_section_content_wrap">
                                                <div id="sc_team_3_wrap" class="sc_team_wrap">
                                                    <div id="sc_team_3" class="sc_team sc_team_style_team-4 width_100_per">
                                                    <h2 style="text-align: center;"class="sc_team_title sc_item_title">Tu pago está siendo procesado, en cuando tengamos confirmación de la institución financiera nos pondremos en contacto contigo</h2>
                                                        <h3 class="sc_team_title sc_item_title">Esperamos verte pronto en Golfhub</h3>
                                                        <div class="sc_section_content_wrap" style="text-align: center;">
                                                            <a href="inicio" class="sc_button sc_button_square sc_button_style_filled2 sc_button_size_medium margin_top_null margin_bottom_null">Inicio</a>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                                <br>
                                                <br>
                                                <br>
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