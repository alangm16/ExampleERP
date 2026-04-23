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

    <section class="section-padding course" style="padding: 20px 0;">
      <div class="course-top-wrap">
        <div class="container">
            <div class="row justify-content-start">
                <div class="col-lg-7 col-xl-7">
                    <div class="left-heading">
                        <h3>Próximos Drop Ins</h3>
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
              echo '<div class="col-lg-4 col-md-6">
              <a  href="curso/'.$value["PERMALINK"].'"> 
                      <div class="course-block" style="height: 670px">
                        <div class="course-img">
                          <img src="'.$global_public_repo . '/' . $value["IMAGEN"].'" alt="" class="img-fluid" >';
                        }else{
                          echo '<div class="col-lg-4 col-md-6">
                          <div class="course-block" style="height: 100%">
                            <div class="course-img">
                              <img src="assets/images/No-image.png" alt="" class="img-fluid" >';
                        }
                          if($precio_total){
                          echo '<div class="course-price ">$'.$precio_total.' </div>';   
                        }
              echo'    </div>
                        <div class="course-content">
                          <span class="subheading">'.str_replace(",",", ",$value["ETIQUETAS"]).'</span>
                          <h4 >'.$value["NOMBRE"].'</h4>    
                          <p class="mb-3">
                            '.$value["DESCRIPCION_CORTA"].'
                          </p>
                          <div class="course-meta">
                            <span class="course-student" style="display: flex;align-items: center;">
                              <i class="las la-calendar-day" style="font-size: 25px;"></i>
                              '. $fechas .
                            '</span>
                          </div> 
                        </div>
                      </div>
                      </a>
                    </div>';
            }
          ?>
        </div>
      </div>
    </section>
    <section class="section-padding course" style="padding: 50px 0px;">
      <div class="course-top-wrap">
        <div class="container">
            <div class="row justify-content-start">
                <div class="col-lg-7 col-xl-7">
                    <div class="left-heading">
                        <h3>Cursos en línea</h3>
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
              if($value["IMAGEN"]){
                echo '<div class="col-lg-4 col-md-6">
                        <div class="course-block" style="height: 570px">
                          <div class="course-img">
                            <img src="'.$global_public_repo . '/' . $value["IMAGEN"].'" alt="" class="img-fluid ">';
                          }else{
                            echo '<div class="col-lg-4 col-md-6">
                            <div class="course-block" style="height: 100%">
                              <div class="course-img">
                                <img src="assets/images/No-image.png" alt="" class="img-fluid" >';
                          }
                           
                            echo '<div class="course-price ">$'.$value["COSTO"].' </div>';   
                          
              echo'    </div>
                        <div class="course-content">
                          <span class="subheading">'.str_replace(",",", ",$value["ETIQUETAS"]).'</span>
                          <h4 ><a style="color: #5C7761;" href="curso-linea/'.$value["PERMALINK"].'">'.$value["NOMBRE"].'</a></h4>    
                          <p class="mb-3">
                            '.$value["RESUMEN"].'
                          </p>
                        </div>
                      </div>
                    </div>';
            }
          ?>
        </div>
      </div>
    </section>
    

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

