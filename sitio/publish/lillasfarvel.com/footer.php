<div class="section-042" ng-controller="contacto_controller" ng-init="init();">
    
    <div class="container">
        <div class="kreen-heading style-01" style="padding-bottom: 15px;">
            <div class="heading-inner">
                 <h3 class="title text-center"> 
                    Contáctanos
                </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <img class="img-contacto" src="<?php echo $ref_rel; ?>assets/images/lillas/banner-contacto-2.jpg">
            </div>
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12" id="formulario-contacto">
                        <div role="form" class="wpcf7">
                            <form class="wpcf7-form">
                                <p><label> Nombre completo *<br>
                                    <span class="wpcf7-form-control-wrap your-name">
                                        <input name="your-name" id="txtName" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" type="text"></span>
                                </label></p>
                                <!-- <p><label> Apellido *<br>
                                    <span class="wpcf7-form-control-wrap your-name">
                                        <input name="your-lastname" id="txtLastname" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" type="text"></span>
                                </label></p> -->
                                <p><label> Teléfono <br>
                                    <span class="wpcf7-form-control-wrap your-name">
                                        <input name="your-phone" id="txtPhone" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" placeholder="opcional" type="text"></span>
                                </label></p>
                                <p><label> Email *<br>
                                    <span class="wpcf7-form-control-wrap your-email">
                                        <input name="your-email" id="txtEmail" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" type="email"></span>
                                </label></p>
                                <p><label> Mensaje *<br>
                                    <span class="wpcf7-form-control-wrap your-message">
                                        <textarea name="your-message" id="txtMessage" cols="40" rows="3" class="wpcf7-form-control wpcf7-textarea"></textarea></span>
                                </label></p>
                                <p><input value="Enviar" class="wpcf7-form-control wpcf7-submit" ng-click="btn_contacto();" ng type="submit"></p>
                               </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-008" style="margin-top: 40px;">
       <div class="kreen-heading style-01">
            <div class="heading-inner">
                 <h3 class="title text-center"> 
                    Síguenos en Instagram
                    <a href="https://www.instagram.com/lillasfarvel/" target="_blank">
                        @lillasfarvel
                    </a>
                </h3>
            </div>
        </div>
        <div class="kreen-instagram style-01">
            <div class="instagram-owl owl-slick"
                 data-slick="{&quot;arrows&quot;:false,&quot;slidesMargin&quot;:15,&quot;dots&quot;:false,&quot;infinite&quot;:false,&quot;speed&quot;:30,&quot;slidesToShow&quot;:4,&quot;rows&quot;:1}"
                 data-responsive="[{&quot;breakpoint&quot;:480,&quot;settings&quot;:{&quot;slidesToShow&quot;:2,&quot;slidesMargin&quot;:&quot;10&quot;}},{&quot;breakpoint&quot;:768,&quot;settings&quot;:{&quot;slidesToShow&quot;:3,&quot;slidesMargin&quot;:&quot;10&quot;}},{&quot;breakpoint&quot;:992,&quot;settings&quot;:{&quot;slidesToShow&quot;:4,&quot;slidesMargin&quot;:&quot;15&quot;}},{&quot;breakpoint&quot;:1200,&quot;settings&quot;:{&quot;slidesToShow&quot;:5,&quot;slidesMargin&quot;:&quot;15&quot;}},{&quot;breakpoint&quot;:1500,&quot;settings&quot;:{&quot;slidesToShow&quot;:5,&quot;slidesMargin&quot;:&quot;15&quot;}}]">
                <div class="rows-space-0">
                    <a target="_blank" href="{{instagram[0].INSTAGRAM_LINK}}" class="item" tabindex="0">
                        <img class="img-responsive lazy" src="{{instagram[0].INSTAGRAM_IMG}}" alt="">   
                        <span class="instagram-info">
                             <span class="social-wrap">
                                @lillasfarvel
                            </span>
                        </span>
                    </a>
                </div>
                <div class="rows-space-0">
                    <a target="_blank" href="{{instagram[1].INSTAGRAM_LINK}}" class="item" tabindex="0">
                        <img class="img-responsive lazy" src="{{instagram[1].INSTAGRAM_IMG}}" alt="">
                        <span class="instagram-info">
                             <span class="social-wrap">
                                @lillasfarvel
                            </span>
                        </span>
                    </a>
                </div>
                <div class="rows-space-0">
                    <a target="_blank" href="{{instagram[2].INSTAGRAM_LINK}}" class="item" tabindex="0">
                        <img class="img-responsive lazy" src="{{instagram[2].INSTAGRAM_IMG}}" alt="">
                        <span class="instagram-info">
                             <span class="social-wrap">
                                @lillasfarvel
                            </span>
                        </span>
                    </a>
                </div>
                <div class="rows-space-0">
                    <a target="_blank" href="{{instagram[2].INSTAGRAM_LINK}}" class="item" tabindex="0">
                        <img class="img-responsive lazy" src="{{instagram[3].INSTAGRAM_IMG}}" alt="">
                        <span class="instagram-info">
                             <span class="social-wrap">
                                @lillasfarvel
                            </span>
                        </span>
                    </a>
                </div>
                <div class="rows-space-0">
                    <a target="_blank" href="{{instagram[4].INSTAGRAM_LINK}}" class="item" tabindex="0">
                        <img class="img-responsive lazy" src="{{instagram[4].INSTAGRAM_IMG}}" alt="">
                        <span class="instagram-info">
                             <span class="social-wrap">
                                @lillasfarvel
                            </span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
</div>
<footer id="footer" ng-controller="contacto_controller" class="footer style-03">
    <div class="section-001 section-020">
        <div class="container">
            <div class="kreen-newsletter style-03">
                <div class="newsletter-inner">
                    <div class="newsletter-info">
                        <div class="newsletter-wrap">
                            <h3 class="title">Suscríbete</h3>
                            <h4 class="subtitle">Boletín de noticias</h4>
                            <p class="desc">
                                Registrate y obtén un descuento en la primera compra
                            </p>
                        </div>
                    </div>
                    <div class="newsletter-form-wrap">
                        <div class="newsletter-form-inner">
                            <input class="email email-newsletter" id="subs-mail" name="email" placeholder="Déjanos tu correo ..." ng-model="obj_suscriptor.EMAIL" type="email">
                            <a class="button btn-submit submit-newsletter" ng-click="btn_suscribir();">
                                <span class="text">Subscribe</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="kreen-socials style-02">
                <div class="content-socials">
                    <ul class="socials-list">
                        <li>
                            <a href="https://www.facebook.com/lillas.farvel" target="_blank">
                                <i class="fa fa-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/lillasfarvel/" target="_blank">
                                <i class="fa fa-instagram"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="section-021">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p>© Copyright 2020 <a href="#">Llillas Farvel</a>. Todos los derechos reservados.</p>
                </div>
                <div class="col-md-6">
                    <div class="kreen-listitem style-03">
                        <div class="listitem-inner">
                            <ul class="listitem-list">
                                <li>
                                    <a href="#" target="_self">
                                        servicioacliente@lillasfarvel.com </a>
                                </li>
                                <li>
                                    <a data-toggle="modal" data-target="#modal-sobre-nosotros">
                                        Sobre nosotros </a>
                                </li>
                                <li>
                                    <a href="#" target="_self">
                                        Facturación </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<div class="modal fade in" id="modal-sobre-nosotros" tabindex="-1" role="dialog" style="background-color: #80823c7a;">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
       <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Sobre nosotros</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <p>
                    Lillas Farvel nace de la necesidad de conocer  productos y servicios que nos ayuden a obtener un balance entre las 3 principales categorías que sostienen al ser humano, como lo son : mente, cuerpo y alma.  
                </p>
                <p>
                    Este lugar fue diseñado para que en un solo sitio logres obtener todo lo necesario para tu crecimiento y bienestar integral.
                </p>
                <p>
                    Te invitamos a formar parte de esta tribu Lilla's Farvel, estamos seguros que juntos vamos a aprender mucho.
                </p>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- <div class="footer-device-mobile">
    <div class="wapper">
        <div class="footer-device-mobile-item device-home">
            <a href="index.html">
					<span class="icon">
						<span class="pe-7s-home"></span>
					</span>
                Inicio
            </a>
        </div>
        <div class="footer-device-mobile-item device-home device-wishlist">
            <a href="wishlist.html">
					<span class="icon">
						<span class="pe-7s-like"></span>
					</span>
                Favoritos
            </a>
        </div>
        <div class="footer-device-mobile-item device-home device-cart">
            <a href="cart.html">
					<span class="icon">
						<span class="pe-7s-shopbag"></span>
						<span class="count-icon">
							0
						</span>
					</span>
                <span class="text">Bolsa</span>
            </a>
        </div>
        <div class="footer-device-mobile-item device-home device-user">
            <a href="my-account.html">
					<span class="icon">
						<span class="pe-7s-user"></span>
					</span>
                Tienda
            </a>
        </div>
    </div>
</div> -->