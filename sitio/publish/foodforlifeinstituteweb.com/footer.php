<!-- Footer Start -->
<div class="section footer-section">

  <!-- Footer Content Section Start -->
  <div class="footer-content">
    <div class="container">

      <div class="footer-wrapper">

        <!-- Logo and Title -->
        <div class="footer-column footer-logo-column">
          <img src="<?= $ref_rel ?>assets/images/logo-claro.png" alt="Food for Life Institute" class="footer-logo" />
        </div>

        <!-- Social Media -->
        <div class="footer-column footer-social-column">
          <h4 style="color: white !important;">Conécta con nosotros</h4>
          <div class="social-icons">
            <a href="https://www.instagram.com/foodforlifeinstitute?igsh=MXdwY3pxcnpxczg2dw==" target="_blank" aria-label="Instagram">
              <i class="icofont-instagram"></i>
            </a>
            <a href="https://www.youtube.com/@foodforlifeinstitute3832" target="_blank" aria-label="YouTube">
              <i class="fab fa-youtube"></i>
            </a>
            <a href="https://www.facebook.com/profile.php?id=100090330417712&mibextid=ZbWKwL" target="_blank" aria-label="Facebook">
              <i class="icofont-facebook"></i>
            </a>
            <a href="https://www.tiktok.com/@food4lifeinstitute?_t=ZM-8sjZ3H5ZGtS&_r=1" target="_blank" aria-label="TikTok">
            <i class="fab fa-tiktok"></i>
            </a>

          </div>
        </div>

        <!-- Quick Links -->
        <div class="footer-column footer-links-column">
          <div class="links-section">
            <h4  style="color: white !important;">Links rápidos</h4>
            <ul>
              <li><a href="#">Master en nutrición sistémica</a></li>
              <li><a href="#">Novedades</a></li>
              <li><a href="#">Cursos y Drop-ins</a></li>
              <li><a href="#">Teachers training</a></li>
            </ul>
          </div>

          <div class="links-section">
            <h4 style="color: white !important;">Contáctanos</h4>
            <ul>
              <li><a href="">Mándanos mail</a></li>
              <li><a href="">WhatsApp</a></li>
              <li><a href="#">Contáctanos</a></li>
              <li><a href="#">Saca una cita</a></li>
            </ul>
          </div>
        </div>

      </div> <!-- footer-wrapper -->

    </div> <!-- container -->
  </div> <!-- footer-content -->

  <!-- Footer Copyright Section -->
  <div class="footer-copyright">
    <div class="container">
      <p style="color: white !important;">&copy; 2025 Food for life institute <a href="<?=$ref_rel?>aviso" target="_blank">Aviso de privacidad</a></p>
    </div>
  </div>

</div>
<?php
// Hacer accesibles las variables del index.php
global $popup_data;
global $global_public_repo;
global $current_view;

// -------------------------------------------------------------------------
// START: CÓDIGO DEL POPUP (RENDERIZADO Y CONTROL DE VISIBILIDAD)
// -------------------------------------------------------------------------

if (!empty($popup_data)) {
    // Definiciones de variables de PHP
    $titulo = htmlspecialchars($popup_data['TITULO'] ?? '');
    $subtitulo = htmlspecialchars($popup_data['SUBTITULO'] ?? '');
    $texto = nl2br(htmlspecialchars($popup_data['TEXTO'] ?? ''));
    $btn_link = htmlspecialchars($popup_data['BOTON_LINK'] ?? '#');
    $btn_texto = htmlspecialchars($popup_data['BOTON_TEXTO'] ?? 'Más información');
    $imagen_url = $popup_data['IMAGEN'] ? "{$global_public_repo}/{$popup_data['IMAGEN']}" : null;
?>
<div class="popup-overlay" id="popupOverlay" style="display: none;"></div>

<div class="popup-container" id="popupContainer" style="display: none;">
    <div class="popup-content">
        <span class="close-popup" id="closePopup">&times;</span>
        
        <?php if ($titulo): ?>
            <p class="popup-titulo"><?= $titulo ?></p>
        <?php endif; ?>

        <?php if ($subtitulo): ?>
            <p class="popup-subtitle"><?= $subtitulo ?></p>
        <?php endif; ?>

        <?php if ($imagen_url): ?>
            <img src="<?= $imagen_url ?>" alt="<?= $titulo ?>" class="popup-image" />
        <?php endif; ?>

        
        <?php if ($texto): ?>
            <p class="popup-subtitle"><?= $texto ?></p>
        <?php endif; ?>
        
        <?php if ($btn_texto): ?>
            <a href="<?= $btn_link ?>" class="btn-popup"><?= $btn_texto ?></a>
        <?php endif; ?>
    </div>
</div>  
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const popupContainer = document.getElementById('popupContainer');
        const popupOverlay = document.getElementById('popupOverlay');
        const closePopupBtn = document.getElementById('closePopup');
        
        const hidePopup = () => {
            popupOverlay.style.display = 'none';
            popupContainer.style.display = 'none';
        };

        // --- LÓGICA DE MOSTRAR ---
        popupOverlay.style.display = 'block';
        popupContainer.style.display = 'block';

        if (closePopupBtn) {
            closePopupBtn.addEventListener('click', hidePopup);
        }
        if (popupOverlay) {
            popupOverlay.addEventListener('click', hidePopup);
        }
    });
</script>
<?php } ?>
<!-- Footer End -->


<!--Back To Start-->
<!--
<a href="#" class="back-to-top">
    <i class="icofont-simple-up"></i>
</a>-->
<!--Back To End-->