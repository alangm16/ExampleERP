<style>
  img.tamano-polanco {
    width: 100px;
    height: 100px;
  }
</style>
<!-- START CARRUSEL -->
<section class="section-slider slider-style-2 clearfix">
  <h1 class="element-invisible">Slider</h1>
  <div id="slider-revolution">
    <ul>
      <li data-transition="fade">

      <!--  <img src="assets/images/slider/img-4.jpg " data-bgposition="left center" data-duration="14000" data-bgpositionend="right center" alt="">-->
        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["item1-img-1"][0]; ?>" data-bgposition="left center" data-duration="14000" data-bgpositionend="right center" alt="Slider 1">

        <div class="tp-caption sft fadeout" data-x="center" data-y="195" data-speed="700" data-start="1300" data-easing="easeOutBack">
          <img src="assets/images/icon-slider-1.png" alt="Icon Slider 1">
          <!-- <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["item1-icon-1"][0]; ?>" alt=""> -->
        </div>

        <div class="tp-caption sft fadeout slider-caption-sub slider-caption-sub-3" data-x="center" data-y="220" data-speed="700" data-start="1500" data-easing="easeOutBack">
          <!--<span class="font-neutraface">EACH HOTEL IS</span>-->
          <span class="font-neutraface"><?php echo $SECCIONES["PRINCIPAL"]["item1-tittle-sm"][0]; ?></span>
        </div>

        <div class="tp-caption sfb fadeout slider-caption slider-caption-3" data-x="center" data-y="260" data-speed="700" data-easing="easeOutBack" data-start="2000">
          <!--<span class="font-neutraface">UNIQUE 60%</span>-->
          <span class="font-neutraface"><?php echo $SECCIONES["PRINCIPAL"]["item1-tittle-xl"][0]; ?></span>

        </div>

        <!--<div class="tp-caption sfb fadeout slider-caption-sub slider-caption-sub-3" data-x="center" data-y="365" data-easing="easeOutBack" data-speed="700" data-start="2200"><span class="font-neutraface">JUST LIKE YOU</span></div>-->
        <div class="tp-caption sfb fadeout slider-caption-sub slider-caption-sub-3" data-x="center" data-y="365" data-easing="easeOutBack" data-speed="700" data-start="2200"><span class="font-neutraface">
        <?php echo $SECCIONES["PRINCIPAL"]["item1-tittle-sm-2"][0]; ?>
        </span></div>


        <div class="tp-caption sfb fadeout slider-caption-sub slider-caption-sub-3" data-x="center" data-y="395" data-easing="easeOutBack" data-speed="700" data-start="2400"><img src="assets/images/icon-slider-2.png" alt="icon-slider-2"></div>
        <!-- <div class="tp-caption sfb fadeout slider-caption-sub slider-caption-sub-3" data-x="center" data-y="395" data-easing="easeOutBack" data-speed="700" data-start="2400"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["item1-icon-2"][0]; ?>" alt=""></div> -->


      </li>

      <li data-transition="fade">
        <!--<img src="assets/images/home-3/slider-2.png" data-bgposition="left center" data-duration="14000" data-bgpositionend="right center" alt="">-->
        <img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["item2-img-1"][0]; ?>" data-bgposition="left center" data-duration="14000" data-bgpositionend="right center" alt="Slider 2">


        <div class="tp-caption sft fadeout slider-caption-sub slider-caption-1" data-x="center" data-y="100" data-speed="700" data-start="1500" data-easing="easeOutBack">
          <img class="tamano-polanco" src="assets/images/anapolanco/logo-white.png" alt="Icon White">
          <!-- <img class="tamano-polanco" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["item2-icon-1"][0]; ?>" alt="icons"> -->

        </div>

        <div class="tp-caption sft fadeout slider-caption-sub slider-caption-1" data-x="center" data-y="240" data-speed="700" data-start="1500" data-easing="easeOutBack">
          <!--<span class="font-neutraface">WELCOME TO</span>-->
          <span class="font-neutraface"><?php echo $SECCIONES["PRINCIPAL"]["item2-tittle-sm"][0]; ?></span>

        </div>

        <div class="tp-caption sfb fadeout slider-caption slider-caption-sub-1" data-x="center" data-y="280" data-speed="700" data-easing="easeOutBack" data-start="2000">
          <!--<span class="font-neutraface">ANA POLANCO</span>-->
          <span class="font-neutraface"><?php echo $SECCIONES["PRINCIPAL"]["item2-tittle-xl"][0]; ?></span>
        </div>

        <!--<a href="#" class="tp-caption sfb fadeout awe-btn awe-btn-12 awe-btn-slider" data-x="center" data-y="380" data-easing="easeOutBack" data-speed="700" data-start="2200"><span class="font-neutraface">VIEW NOW</span></a>-->
        <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["item2-btn"][0], true)["link"]; ?>" class="tp-caption sfb fadeout awe-btn awe-btn-12 awe-btn-slider" data-x="center" data-y="380" data-easing="easeOutBack" data-speed="700" data-start="2200"><span class="font-neutraface">
        <?php echo json_decode($SECCIONES["PRINCIPAL"]["item2-btn"][0], true)["texto"]; ?>
        </span></a>

      </li>

    </ul>
  </div>
</section>
<!-- END CARRUSEL -->

<!-- CHECK AVAILABILITY -->
<section class="section-check-availability availability-style-2 clearfix" id="amenitie">
  <div class="container">
    <div class="check-availability">
      <form id="ajax-form-search-room" class="mb50" action="search_step_2.php" method="post">
        <div class="availability-form mb40">


          <div style="width: 150px; display:inline-block; margin-right: 10px;">
            <h5 class="text-danger text-left">Arrival date</h5>
            <input type="text" name="arrive" class="awe-calendar from" value="<?php echo date("m/d/Y"); ?>">
          </div>
          <div style="width: 150px; display:inline-block; margin-right: 10px;">
            <h5 class="text-danger text-left">Departure date</h5>
            <input type="text" name="departure" class="awe-calendar to" value="<?php echo date("m/d/Y", strtotime(date("m/d/Y") . "+1 days")); ?>">
          </div>
          <div class="btn-group btn-check-ava" style="width: 150px; display:inline-block;">
            <input class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-ca" type="button" onclick="checkAvailability()" value="Check Availability">
            <!--<button class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-ca" onclick="checkAvailability()">Check Availability</button>-->
          </div>

        </div>
        <!-- <div class="vailability-submit">
                    <button class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind">Check Availability</button>
                </div> -->
      </form>
    </div>
  </div>
  <div class="col-md-12">
    <div class="accomd-modations-header">
      <h2 class="heading"><?php echo $SECCIONES["PRINCIPAL"]["titulo-contenido"][0]; ?></h2>
      <img src="assets/images/icon-accmod.png" alt="Icon Accmod">
      <p> 
        <?php echo $SECCIONES["PRINCIPAL"]["texto-contenido"][0]; ?>
      </p>
    </div>
  </div>
</section>
<!-- END / CHECK AVAILABILITY -->

<!-- ACCOMMODATIONS -->
<section class="ot-out-best ot-accomd-modations" id="room" style="padding-top: 100px;">
  <div class="container">
    <div class="content content-carrusel">
      <div class="row">
        <div class="col col-xs-12 col-lg-6 col-lg-offset-3">
          <!-- <div class="ot-heading pt45 pb60 text-center"> -->
          <!-- <div class="ot-heading mb40 row-20 text-center"> -->
          <div class="ot-heading pt45 pb-60 text-center">
            <h2>Rooms</h2>
          </div>
        </div>
      </div>
      <div class="owl-single owl-best to-rooms" data-single_item="false" data-desktop="3" data-small_desktop="2" data-tablet="2" data-mobile="1" data-nav="true" data-pagination="false">
        <div class="item-carrusel room-item col-xs-12 col-sm-4">
          <div class="text-center accomd-modations-room_1">
            <div class="img">
              <!--<a href="#"><img class="img-responsive img-full" src="assets/images/room/img-1.jpg" alt=""></a>-->
              <a href="#"><img class="img-responsive img-full" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-carrousel-1"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-1"][0]; ?>"></a>
            </div>
            <!--<h2 class="title"><a href="!#">Luxury Room</a></h2>-->
            <h2 class="title"><a href="!#"> <?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-1"][0]; ?> </a></h2>
            <!--<p class="price">Start from $120 per day</p>-->
            <p class="price"> <?php echo $SECCIONES["PRINCIPAL"]["precio-carrousel-1"][0]; ?> </p>

            <div class="info upper">
              <p>
                <!--<span class="number">02</span> -->
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["personas-carrousel-1"][0]; ?> </span>
                <span>Max Guest</span>
              </p>
              <p>
                <!--<span class="number">34.5</span>-->
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["size-carrousel-1"][0]; ?> </span>
                <span>Size M<sup>2</sup></span>

              </p>
              <p>
                <!--<span class="number">01</span>-->
                <span class="number"><?php echo $SECCIONES["PRINCIPAL"]["baños-carrousel-1"][0]; ?></span>
                <span> Bedroom</span>
              </p>
            </div>
            <!--<a class="awe-btn awe-btn-default btn-medium font-hind f12 bold" href="!#"> View Details</a>-->
            <a class="awe-btn awe-btn-default btn-medium font-hind f12 bold" href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-1"][0], true)["link"]; ?>">
              <?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-1"][0], true)["texto"]; ?></a>

          </div>
        </div>
        <div class="item-carrusel room-item col-xs-12 col-sm-4">
          <div class="text-center accomd-modations-room_1">
            <div class="img">
              <a href="#"><img class="img-responsive img-full" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-carrousel-2"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-2"][0]; ?> "></a>
            </div>
            <h2 class="title"><a href="!#"> <?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-2"][0]; ?> </a></h2>

            <p class="price"> <?php echo $SECCIONES["PRINCIPAL"]["precio-carrousel-2"][0]; ?> </p>
            <div class="info upper">
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["personas-carrousel-2"][0]; ?> </span>
                <span>Max Guest</span>
              </p>
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["size-carrousel-2"][0]; ?> </span>
                <span>Size M<sup>2</sup></span>

              </p>
              <p>
                <span class="number"><?php echo $SECCIONES["PRINCIPAL"]["baños-carrousel-2"][0]; ?></span>
                <span> Bedroom</span>
              </p>
            </div>
            <a class="awe-btn awe-btn-default btn-medium font-hind f12 bold" href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-2"][0], true)["link"]; ?>">
              <?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-2"][0], true)["texto"]; ?></a>
          </div>
        </div>
        <div class="item-carrusel room-item col-xs-12 col-sm-4">
          <div class="text-center accomd-modations-room_1">
            <div class="img">
              <a href="#"><img class="img-responsive img-full" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-carrousel-3"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-3"][0]; ?>"></a>
            </div>
            <h2 class="title"><a href="!#"> <?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-3"][0]; ?> </a></h2>

            <p class="price"> <?php echo $SECCIONES["PRINCIPAL"]["precio-carrousel-3"][0]; ?> </p>
            <div class="info upper">
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["personas-carrousel-3"][0]; ?> </span>
                <span>Max Guest</span>
              </p>
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["size-carrousel-3"][0]; ?> </span>
                <span>Size M<sup>2</sup></span>

              </p>
              <p>
                <span class="number"><?php echo $SECCIONES["PRINCIPAL"]["baños-carrousel-3"][0]; ?></span>
                <span> Bedroom</span>
              </p>
            </div>
            <a class="awe-btn awe-btn-default btn-medium font-hind f12 bold" href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-3"][0], true)["link"]; ?>">
              <?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-3"][0], true)["texto"]; ?></a>
          </div>
        </div>
        <div class="item-carrusel room-item col-xs-12 col-sm-4">
          <div class="text-center accomd-modations-room_1">
            <div class="img">
              <a href="#"><img class="img-responsive img-full" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-carrousel-4"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-4"][0]; ?>"></a>
            </div>
            <h2 class="title"><a href="!#"> <?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-4"][0]; ?> </a></h2>

            <p class="price"> <?php echo $SECCIONES["PRINCIPAL"]["precio-carrousel-4"][0]; ?> </p>
            <div class="info upper">
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["personas-carrousel-4"][0]; ?> </span>
                <span>Max Guest</span>
              </p>
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["size-carrousel-4"][0]; ?> </span>
                <span>Size M<sup>2</sup></span>

              </p>
              <p>
                <span class="number"><?php echo $SECCIONES["PRINCIPAL"]["baños-carrousel-4"][0]; ?></span>
                <span> Bedroom</span>
              </p>
            </div>
            <a class="awe-btn awe-btn-default btn-medium font-hind f12 bold" href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-4"][0], true)["link"]; ?>">
              <?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-4"][0], true)["texto"]; ?></a>
          </div>
        </div>
        <div class="item-carrusel room-item col-xs-12 col-sm-4">
          <div class="text-center accomd-modations-room_1">
            <div class="img">
              <a href="#"><img class="img-responsive img-full" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-carrousel-5"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-5"][0]; ?>"></a>
            </div>
            <h2 class="title"><a href="!#"> <?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-5"][0]; ?> </a></h2>

            <p class="price"> <?php echo $SECCIONES["PRINCIPAL"]["precio-carrousel-5"][0]; ?> </p>
            <div class="info upper">
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["personas-carrousel-5"][0]; ?> </span>
                <span>Max Guest</span>
              </p>
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["size-carrousel-5"][0]; ?> </span>
                <span>Size M<sup>2</sup></span>

              </p>
              <p>
                <span class="number"><?php echo $SECCIONES["PRINCIPAL"]["baños-carrousel-5"][0]; ?></span>
                <span> Bedroom</span>
              </p>
            </div>
            <a class="awe-btn awe-btn-default btn-medium font-hind f12 bold" href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-5"][0], true)["link"]; ?>">
              <?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-5"][0], true)["texto"]; ?></a>
          </div>
        </div>
        <div class="item-carrusel room-item col-xs-12 col-sm-4">
          <div class="text-center accomd-modations-room_1">
            <div class="img">
              <a href="#"><img class="img-responsive img-full" src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-carrousel-6"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-6"][0]; ?>"></a>
            </div>
            <h2 class="title"><a href="!#"> <?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-6"][0]; ?> </a></h2>

            <p class="price"> <?php echo $SECCIONES["PRINCIPAL"]["precio-carrousel-6"][0]; ?> </p>
            <div class="info upper">
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["personas-carrousel-6"][0]; ?> </span>
                <span>Max Guest</span>
              </p>
              <p>
                <span class="number"> <?php echo $SECCIONES["PRINCIPAL"]["size-carrousel-6"][0]; ?> </span>
                <span>Size M<sup>2</sup></span>

              </p>
              <p>
                <span class="number"><?php echo $SECCIONES["PRINCIPAL"]["baños-carrousel-6"][0]; ?></span>
                <span> Bedroom</span>
              </p>
            </div>
            <a class="awe-btn awe-btn-default btn-medium font-hind f12 bold" href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-6"][0], true)["link"]; ?>">
              <?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-carrousel-6"][0], true)["texto"]; ?></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END / ACCOMMODATIONS -->

<!-- ABOUT -->
<section class="section-home-about ot-out-best" id="blog" style="padding-top: 130px;">
  <div class="container">
    <div class="content content-carrusel">
      <div class="owl-single owl-best in-the-press" data-single_item="false" data-desktop="1" data-small_desktop="1" data-tablet="1" data-mobile="1" data-nav="true" data-pagination="false">
        <div class="row row-press">
          <div class="col-sm-6 col-press-6 in-the-press-img">
            <div class="img">
              <!--<a href="#"><img src="assets/images/home/ourbest/img-1.jpg" alt=""></a>-->
              <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-comment-1"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-1"][0]; ?>"></a>
            </div>
          </div>
          <div class="col-sm-6 col-press-6">
            <div class="text">
              <!--<h2 class="heading">In the Press 1</h2>-->
              <h2 class="heading"><?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-1"][0]; ?></h2>

              <span class="box-border"></span>
              <!--<p class="comment-p">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock.</p>-->
              <p class="comment-p"><?php echo $SECCIONES["PRINCIPAL"]["comment-1"][0]; ?></p>

              <!--<button class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-custom">Ver en sitio</button>-->
              <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-comment-1"][0], true)["link"]; ?>" class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-custom"><?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-comment-1"][0], true)["texto"]; ?></a>

            </div>
          </div>
        </div>
        <div class="row row-press">
          <div class="col-sm-6 col-press-6 in-the-press-img">
            <div class="img">
              <!--<a href="#"><img src="assets/images/home/ourbest/img-1.jpg" alt=""></a>-->
              <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-comment-2"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-2"][0]; ?>"></a>
            </div>
          </div>
          <div class="col-sm-6 col-press-6">
            <div class="text">
              <!--<h2 class="heading">In the Press 1</h2>-->
              <h2 class="heading"><?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-2"][0]; ?></h2>

              <span class="box-border"></span>
              <!--<p class="comment-p">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock.</p>-->
              <p class="comment-p"><?php echo $SECCIONES["PRINCIPAL"]["comment-2"][0]; ?></p>

              <!--<button class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-custom">Ver en sitio</button>-->
              <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-comment-2"][0], true)["link"]; ?>" class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-custom"><?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-comment-2"][0], true)["texto"]; ?></a>

            </div>
          </div>
        </div>
        <div class="row row-press">
          <div class="col-sm-6 col-press-6 in-the-press-img">
            <div class="img">
              <!--<a href="#"><img src="assets/images/home/ourbest/img-1.jpg" alt=""></a>-->
              <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-comment-3"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-3"][0]; ?>"></a>
            </div>
          </div>
          <div class="col-sm-6 col-press-6">
            <div class="text">
              <!--<h2 class="heading">In the Press 1</h2>-->
              <h2 class="heading"><?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-3"][0]; ?></h2>

              <span class="box-border"></span>
              <!--<p class="comment-p">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock.</p>-->
              <p class="comment-p"><?php echo $SECCIONES["PRINCIPAL"]["comment-3"][0]; ?></p>

              <!--<button class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-custom">Ver en sitio</button>-->
              <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-comment-3"][0], true)["link"]; ?>" class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-custom"><?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-comment-3"][0], true)["texto"]; ?></a>

            </div>
          </div>
        </div>
        <div class="row row-press">
          <div class="col-sm-6 col-press-6 in-the-press-img">
            <div class="img">
              <!--<a href="#"><img src="assets/images/home/ourbest/img-1.jpg" alt=""></a>-->
              <a href="#"><img src="<?php echo $global_public_repo . '/' . $SECCIONES["PRINCIPAL"]["img-comment-4"][0]; ?>" alt="<?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-4"][0]; ?>"></a>
            </div>
          </div>
          <div class="col-sm-6 col-press-6">
            <div class="text">
              <!--<h2 class="heading">In the Press 1</h2>-->
              <h2 class="heading"><?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-4"][0]; ?></h2>

              <span class="box-border"></span>
              <!--<p class="comment-p">Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock.</p>-->
              <p class="comment-p"><?php echo $SECCIONES["PRINCIPAL"]["comment-4"][0]; ?></p>

              <!--<button class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-custom">Ver en sitio</button>-->
              <a href="<?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-comment-4"][0], true)["link"]; ?>" class="awe-btn awe-btn-13 pr30 pl30 f16 bold font-hind btn-custom"><?php echo json_decode($SECCIONES["PRINCIPAL"]["btn-comment-4"][0], true)["texto"]; ?></a>

            </div>
          </div>
        </div>        
      </div>
    </div>
  </div>
</section>
<!-- END - ABOUT -->

<!-- START MAP -->
<section class="mt60">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <?php echo $SECCIONES["PRINCIPAL"]["ubicacion-anapolanco"][0]; ?>
      </div>
    </div>
  </div>
</section>
<!-- END MAP -->

<script>
  fechaArrive = null;
  fechaDeparture = null;

  function checkAvailability() {
    fechaArrive = document.getElementsByName("arrive")[0].value.split('/').reverse().join('-');
    const [diaA, mesA, anoA] = fechaArrive.split('-');
    let fechaArriveForm = `${diaA}-${anoA}-${mesA}`;

    fechaDeparture = document.getElementsByName("departure")[0].value.split('/').reverse().join('-');
    const [diaD, mesD, anoD] = fechaDeparture.split('-');
    let fechaDepartureForm = `${diaD}-${anoD}-${mesD}`;

    href = "https://hotels.cloudbeds.com/reservation/robbPT#checkin=" + fechaArriveForm + "&checkout=" + fechaDepartureForm;
    window.open(href);
  };


  item1 = '<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-1"][0]; ?>';
  item2 = '<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-2"][0]; ?>';
  item3 = '<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-3"][0]; ?>';
  item4 = '<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-4"][0]; ?>';
  item5 = '<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-5"][0]; ?>';
  item6 = '<?php echo $SECCIONES["PRINCIPAL"]["titulo-carrousel-6"][0]; ?>';

  if (!item1 && !item2 && !item3 && !item4 && !item5 && !item6) {
    document.getElementById("accomodations").style.display = "none";
  }

  comment1 = '<?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-1"][0]; ?>';
  comment2 = '<?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-2"][0]; ?>';
  comment3 = '<?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-3"][0]; ?>';
  comment4 = '<?php echo $SECCIONES["PRINCIPAL"]["tittle-comment-4"][0]; ?>';

  if (!comment1 && !comment2 && !comment3 && !comment4) {
    document.getElementById("comments").style.display = "none";
  }
</script>