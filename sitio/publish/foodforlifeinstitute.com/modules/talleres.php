<?php
  $opts = [
        "http" => [
          "method" => "GET",
          "header" => 
          "token: ".$token." \r\n"
        ]
    ];  
  $context = stream_context_create($opts);
  $reponse = file_get_contents($global_apiserver.'/public/webinars/cursos_by_categoria/?cat=2', false, $context);
  $talleres = json_decode($reponse, true)["data"];
 $response = file_get_contents($global_apiserver.'/public/cursos/cursos/', false, $context);
  $cursos = json_decode($response, true);
  //var_dump($cursos);
  $num_talleres = count($talleres);
  $num_cursos = count($cursos);
  // var_dump($talleres[0]["ETIQUETAS"]);

?>

    <!--section class="page-header">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8 col-xl-8">
            <div class="title-block">
              <h1><?php echo $SECCIONES["TALLERES"]["title-block-principal"][0]; ?></h1>
              <ul class="list-inline mb-0">
                <li class="list-inline-item">
                  <a href="#">Home</a>
                </li>
                <li class="list-inline-item">/</li>
                <li class="list-inline-item">
                  <?php echo $SECCIONES["TALLERES"]["title-block-principal"][0]; ?>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section-->

    <style>

.tabs-container {
    background-color: #fff;
    box-shadow: none !important;
    padding: 10px;
}

.tabs-nav ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
    margin-top: 30px;
}

.tabs-nav .tab {
    display: inline-block;
    margin-right: 10px;
}

.tabs-nav .tab a {
    text-decoration: none;
    padding: 12px 20px; 
    color: #5d5d5d;
    background-color: #eeee;
    border-radius: 5px 5px 0 0;
    display: block;
    transition: background-color 0.3s ease; 
}

.tabs-nav .tab a:hover {
    background-color: #ddd;
}

.tabs-nav .tab a.active {
    background-color: #A690A4;
    color: #fff;
}
    </style>


<div class="tabs-container">
<nav class="tabs-nav">
        <ul>
            <li class="tab"><a href="#" class="tablinks" onclick="openTab(event, 'Section1')">Drop Ins</a></li>
            <li class="tab"><a href="#" class="tablinks" onclick="openTab(event, 'Section2')">Cursos en línea</a></li>
        </ul>
    </nav>

    <section class="section-padding course tabcontent" style="padding: 20px 0;" id="Section1">
      <div class="course-top-wrap">
        <div class="container">
            <div class="row justify-content-start">
                <div class="col-lg-7 col-xl-7">
                    <div class="left-heading">
                        <h3></h3>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <p>Mostrando <?php echo $num_talleres; ?> resultados</p>
                </div>
                <!--<div class="col-lg-4">
                    <div class="topbar-search">
                        <form method="get" action="#">
                            <input type="text" placeholder="Buscar..." class="form-control">
                            <label><i class="fa fa-search"></i></label>
                        </form>
                    </div>
                </div>-->
            </div>
        </div>
      </div>
      <div class="container">
        <div class="row align-items-strecth">
          <?php 
            function suma_costos($carry, $item){
                        $carry += $item['COSTO']; 
                        return $carry;
                      }
            function proxima_fecha($a, $b){
              if (isset ($a["PROXIMA_FECHA"]) == false) {
                return PHP_INT_MAX;
              }
              if (strtotime ($a["PROXIMA_FECHA"]) == false) {
                return PHP_INT_MAX;
              }
                  return strtotime($a["PROXIMA_FECHA"]) > strtotime ($b["PROXIMA_FECHA"]);
            }
            usort($talleres, 'proxima_fecha');
            $not_null_array = array_filter($talleres, function($item){
             return $item['PROXIMA_FECHA'] != null;
              });

            $null_array = array_filter($talleres, function($item){
                return $item['PROXIMA_FECHA'] == null;
              });
            $talleres = array_merge($not_null_array, $null_array);
            foreach ($talleres as $key => $value) {
              $response = file_get_contents($global_apiserver.'/public/webinars/webinar/?permalink='.$value["ID"], false, $context);
              $DATOS_WEBINAR = json_decode($response, true)["data"];
              $fechas = $value["PROXIMA_FECHA"] ? 'Próxima fecha: ' . date("d/m/Y", strtotime($value["PROXIMA_FECHA"])) : 'Sin fechas disponibles' ;
              $precio_total = $DATOS_WEBINAR['COSTO']['COSTO'];
              if($value["IMAGEN"]){
                echo '<div class="col-lg-4 col-md-6 mb-4">
                <div class="card carddesktop" style="height:100%">
                  <div class="video"
                    style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                    <div
                    style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                      <a href="curso/' . $value["PERMALINK"] . '">
                        <img src="' . $global_public_repo . '/' . $value["IMAGEN"] . '" style="width: 100%; height: 100%; object-fit: cover;">
                      </a>
                    </div>
                  </div>';
              }else{
                echo '<div class="col-lg-4 col-md-6 mb-4">
                <div class="card carddesktop" style="height:100%">
                  <div class="video"
                    style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                    <div
                    style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                      <a href="' . $value["PERMALINK"] . '">
                        <img src="assets/images/No-image.png" style="width: 100%; height: 100%; object-fit: cover;">
                      </a>
                    </div>
                  </div>';
              }
              echo '<div class="card-body">
                <div class="card-body-up" style="display: flex; flex-direction: column;">
                  <h5 class="card-title">' . $value["NOMBRE"] . '</h5>
                  <p class="card-text">' . $value["DESCRIPCION_CORTA"] . '</p>';
                if($precio_total){
                echo '<div class="row mt-auto" style="display: flex; justify-content: space-between;">
                      <p style="font-size: 17px; font-weight: bolder; color: #8E7E9F !important; margin: 0;">$ ' . $precio_total . ' MXN</p>
                      <button type="button" class="btn4" onclick="window.location.href=\'curso/' . $value["PERMALINK"] . '\';"> Más información</button>
                    </div>
                  </div>
                  <hr>';   
              }else{
                echo '<div class="row mt-auto" style="display: flex; justify-content: space-between;">
                    <p style="font-size: 17px; font-weight: bolder; color: #8E7E9F !important; margin: 0;">Precio no disponible</p>
                    <button type="button" class="btn4" onclick="window.location.href=\'curso/' . $value["PERMALINK"] . '\';"> Más información</button>
                  </div>
                </div>
                <hr>';
              }
          echo'<div style="display: flex; align-items: center;">
                  <img src="' . $ref_rel . 'assets/images/calendario.png" width="6%" height="6%"
                    style="margin-right: 10px;">
                  <p style="margin: 0;">Fecha de inicio: ' . $fechas . '</p>
                </div>
                <div style="display: flex; align-items: center;">
                  <img src="' . $ref_rel . 'assets/images/reloj.png" width="6%" height="6%"
                    style="margin-right: 10px;">
                  <p style="margin: 0;">Horario: ' . $value["HORARIO"] . '</p>
                </div>
                <div style="display: flex; align-items: center;">
                  <img src="' . $ref_rel . 'assets/images/formatos.png" width="6%" height="6%"
                    style="margin-right: 10px;">
                  <p style="margin: 0;">Formato: ' . $value["MODALIDAD_ASISTENCIA"] . '</p>
                </div>
              </div>
              </div>
              </div>';
            }
          ?>
        </div>
      </div>
    </section>
    <section class="section-padding course tabcontent" style="padding: 20px 0;" id="Section2">
      <div class="course-top-wrap">
        <div class="container">
            <div class="row justify-content-start">
                <div class="col-lg-7 col-xl-7">
                    <div class="left-heading">
                        <h3></h3>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <p>Mostrando <?php echo $num_cursos; ?> resultados</p>
                </div>
                <!--<div class="col-lg-4">
                    <div class="topbar-search">
                        <form method="get" action="#">
                            <input type="text" placeholder="Buscar..." class="form-control">
                            <label><i class="fa fa-search"></i></label>
                        </form>
                    </div>
                </div>-->
            </div>
        </div>
      </div>
      <div class="container">
        <div class="row align-items-strecth">
          <?php 
            foreach ($cursos as $key => $value) {
              $response =  file_get_contents($global_apiserver.'/public/cursos/curso_permalink_temario/?permalink='.$value["PERMALINK"], false, $context);
              $curso = json_decode($response);
              if($value["IMAGEN"]){
                echo '<div class="col-lg-4 col-md-6 mb-4">
                <div class="card carddesktop" style="height:100%">
                  <div class="video"
                    style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                     <div
                    style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                      <a href="curso-linea/' . $value["PERMALINK"] . '">
                        <img src="' . $global_public_repo . '/' . $value["IMAGEN"] . '" style="width: 100%; height: 100%; object-fit: cover;">
                      </a>
                    </div>
                  </div>';
                }else{
                  echo '<div class="col-lg-4 col-md-6 mb-4">
                          <div class="card carddesktop" style="height:100%">
                            <div class="video"
                              style="position: relative; overflow: hidden; width: 100%; height: 0; padding-top: 56.25%;">
                               <div
                              style="background-position: center; width: 100%; height: 100%; position: absolute; top: 0; left: 0;">
                                <a href="' . $value["PERMALINK"] . '">
                                  <img src="assets/images/No-image.png" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                </a>
                              </div>
                            </div>';
                }  
                echo '<div class="card-body">
                <div class="card-body-up" style="display: flex; flex-direction: column;">
                  <h5 class="card-title">' . $value["NOMBRE"] . '</h5>
                  <p class="card-text">' . $value["DESCRIPCION_CORTA"] . '</p>
                  <div class="row mt-auto" style="display: flex; justify-content: space-between;">
                      <p style="font-size: 17px; font-weight: bolder; color: #8E7E9F !important; margin: 0;">$ ' . $value["COSTO"] . ' MXN</p>
                      <button type="button" class="btn4" onclick="window.location.href=\'curso-linea/' . $value["PERMALINK"] . '\';"> Más información</button>
                  </div>
                </div>
                <hr>
                <div style="display: flex; align-items: center;">
                  <img src="' . $ref_rel . 'assets/images/calendario.png" width="6%" height="6%"
                    style="margin-right: 10px;">
                  <p style="margin: 0;">Temas: ' . sizeof($curso->TEMARIO) . '</p>
                </div>
                <div style="display: flex; align-items: center;">
                  <img src="' . $ref_rel . 'assets/images/reloj.png" width="6%" height="6%"
                    style="margin-right: 10px;">
                  <p style="margin: 0;">Duración: ' . $value["DURACION"] . '</p>
                </div>
                
              </div>
              </div>
              </div>';
            }
          ?>
        </div>
      </div>
    </section>

  </div>

    <script>
          function openTab(evt, sectionName) {
             var i, tabcontent, tablinks;

             tabcontent = document.getElementsByClassName("tabcontent");
             for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
            }

            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }

             document.getElementById(sectionName).style.display = "block";
             evt.currentTarget.classList.add("active");
        }

        document.addEventListener("DOMContentLoaded", function() {
            document.querySelector(".tablinks").click();
        });

    </script>
    

    <!-- About Section Start -->
    <section class="about-section" style="background-color: #f4f5f8; padding-top: 60px; padding-bottom: 60px;">
      <div class="container">
        <div class="row align-items-stretch">
          <div class="col-lg-6 d-flex flex-column align-items-center justify-content-center">
            <div class="section-heading mt-4 mt-lg-0 mb-2">
              <p class="text-justify"><?php echo $SECCIONES["TALLERES"]["text-block-principal"][0]; ?></p>
            </div>
          </div>
          <div class="col-lg-6 mt-2 mt-lg-0">
            <img src="<?php echo $global_public_repo . '/' . $SECCIONES["TALLERES"]["img-block-principal"][0]; ?>" alt="" class="img-fluid img-diplomados shadow-lg bg-white rounded">
          </div>
        </div>
        </div>
      </div>
    </section>
    <!-- About Section END -->
    
    <!-- Feature section start -->
    <section class="feature-4  pb-0" style="overflow-x: hidden; margin-top: 30px;margin-bottom: 30px;">
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <div class="col-lg-7 col-xl-7">
            <div class="section-heading center-heading">
              <h3><?php echo $SECCIONES["TALLERES"]["title-caracteristicas"][0]; ?></h3>
            </div>
          </div>
          <div class="row">
          <div class="col-md-6 col-lg-4">
            <div class="feature-item h-100">
              <div class="feature-icon">
                <i class="las <?php echo $SECCIONES["TALLERES"]["icon-1"][0]; ?>"></i>
              </div>
              <div class="feature-text">
                <h4><?php echo $SECCIONES["TALLERES"]["text-icon-1"][0]; ?></h4>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mt-2 mt-lg-0">
            <div class="feature-item h-100">
              <div class="feature-icon">
                <i class="las <?php echo $SECCIONES["TALLERES"]["icon-2"][0]; ?>"></i>
              </div>
              <div class="feature-text">
                <h4><?php echo $SECCIONES["TALLERES"]["text-icon-2"][0]; ?></h4>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 mt-2 mt-lg-0">
            <div class="feature-item h-100">
              <div class="feature-icon">
                 <i class="las <?php echo $SECCIONES["TALLERES"]["icon-3"][0]; ?>"></i>
              </div>
              <div class="feature-text">
                <h4><?php echo $SECCIONES["TALLERES"]["text-icon-3"][0]; ?></h4>
              </div>
            </div>
          </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Feature section End -->

