
<?php
// Require composer autoload
require_once __DIR__ . '/vendor/autoload.php';
require "../../../functions/apiserver.php";
$id_articulo = $_REQUEST["id"];
$token1="b08e7da607b0e355d466ec948bbdfafb";
$opts = [
    "http" => [
        "method" => "GET",
        "header" =>
        "token: ".$token1." \r\n"
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents($global_apiserver."/public/blog/articulo/?articulo=".$id_articulo, false, $context);
$ARTICULO = json_decode($response, true)["data"];
$fecha_con_formato = date("d/m/Y", strtotime($ARTICULO['FECHA_CREACION']));
$response = file_get_contents($global_apiserver."/public/blog/articulo/secciones/?articulo=".$id_articulo, false, $context);
$SECCIONES_ARTICULO = json_decode($response, true)["data"];
$value = json_decode($SECCIONES_ARTICULO["VALUE"], true);
$stylesheet = file_get_contents('tortilla.css');
try {
    $mpdf = new \mPDF();

    $mpdf->SetTitle($id_articulo);
    $mpdf->WriteHTML('
    <link rel="stylesheet" media="print" href="../assets/css/tortillapdf.css" />
    <div>
    <img class="logo" src="../assets/images/logo-completo-blanco-fdorosa(nuevo).jpg" width="15%" style="margin-top:-25px; margin-left:85%;">
    </div>
    </div>
	<div class="row">
		<div class="col-sm-9 col-md-9 height_div">');
    $mpdf->WriteHTML('<div class="post-thumb" style=" margin-left: 0px;">
    <h1 class="tortilla_titulo"><b>'.$ARTICULO["TITULO_ARTICULO"].'
    <b></h1>
                        
						<p class="autor">Escrito por: '.$ARTICULO["AUTOR_ARTICULO"].'<br> '.$fecha_con_formato.'</p>
						
						<br>
						<p class="texto_pdf">'.$ARTICULO["RESUMEN"].'<p>
                        </div>
                        <div class="post-content" style="padding-left: 0px; padding-top: 10px;">
						<div class="entry-header text-center" style="margin-bottom: 30px;">' );
                        if ($ARTICULO["IMAGEN"] != "") {
                            $mpdf->WriteHTML( '<a href="'.$ARTICULO["LINK_IMAGEN"].'">
                            <img style="max-width:40%; margin-left:14em;" src="'.$global_public_repo.'/'.$ARTICULO["IMAGEN"].'">');  
                        }
                        if ($ARTICULO["IMAGEN"] != "") {
                            $mpdf->WriteHTML('</a>');  
                        }
                        $mpdf->WriteHTML(' </div>
                        <div class="entry-content" style="text-align: justify;">
                        <p>');
                        if($SECCIONES_ARTICULO){
                            for($i=0; $i < count($SECCIONES_ARTICULO); $i++){
                                if($SECCIONES_ARTICULO[$i]["TIPO"]=="texto"){	
                                    if ($i==0) {
                                        $mpdf->WriteHTML('<div class="row"> ');
                                        $mpdf->WriteHTML('<div class="col-md-12"> ');
                                        $mpdf->WriteHTML(''.$SECCIONES_ARTICULO[$i]["VALUE"].' ');
                                        $mpdf->WriteHTML('</div> ');
                                        $mpdf->WriteHTML('</div>');	
                                    } else {
                                        $mpdf->WriteHTML('<div class="row"> ');
                                        $mpdf->WriteHTML('<div class="col-md-12" style="margin-top:25px;"> ');
                                        $mpdf->WriteHTML('<p class="texto_pdf">'.$SECCIONES_ARTICULO[$i]["VALUE"].'</p>');
                                        $mpdf->WriteHTML('</div> ');
                                        $mpdf->WriteHTML('</div>');
                                    }
                                } 
                                else if ($SECCIONES_ARTICULO[$i]["TIPO"]=="imagen") {
                                    $mpdf->WriteHTML('<div class="row"> ');
                                    $mpdf->WriteHTML('	<div class="col-md-12 text-center" style="align:center;"> ');
                                    $mpdf->WriteHTML( '		<figure>');
                                    $mpdf->WriteHTML( '  		<img style="max-width:40%; margin-left:14em;" src="'.$global_public_repo.'/'.json_decode($SECCIONES_ARTICULO[$i]["VALUE"])->imagen.'">');
                                $mpdf->WriteHTML('		<figcaption align="center " style="font-family: lato;">'.json_decode($SECCIONES_ARTICULO[$i]["VALUE"])->texto.'</figcaption>
                                </figure>');

                                    $mpdf->WriteHTML('	</div> ');
                                    $mpdf->WriteHTML('</div>');
                                }
                                else if ($SECCIONES_ARTICULO[$i]["TIPO"]=="youtube") {
                                    $mpdf->WriteHTML('<div class="row"> ');
                                    $mpdf->WriteHTML('<div class="col-md-12"> ');
                                    $mpdf->WriteHTML(' <a src=""><p>Visitar en youtube'.$SECCIONES_ARTICULO[$i]["VALUE"].'</p></a>');
                                    $mpdf->WriteHTML('</div> ');
                                    $mpdf->WriteHTML('</div>');
                                }
                                
                            }
                        }
                        $mpdf->WriteHTML(' </p>');
                        $mpdf->WriteHTML('</div>');
    $mpdf->SetHTMLFooter('<p style="color:#535353;">Este texto es propiedad de su autor y forma parte del acervo editorial de Tortilla de Maíz Mexicana, A. C. 
    una organización mexicana sin fines de lucro. Consulta más información en <span style="color: #CA125E;">www.fundaciontortilla.org</span> </p>');

    $mpdf->Output($id_articulo.'.pdf', 'D'); 
} catch (\Mpdf\MpdfException $e) { // Note: safer fully qualified exception 
                                   //       name used for catch
    // Process the exception, log, print etc.
    echo $e->getMessage();
} 