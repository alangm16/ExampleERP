<style>
/* CSS para v-cloak - ocultar elementos hasta que Vue.js esté listo */
[v-cloak] {
    display: none !important;
}

.card-button-pop { top: -10px !important; } #categories { display: none !important; } .articles__mobile.editable { display: none !important; }

.content-article {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  width: 200px;
  height: 180px;
}

.swal2-icon.swal2-warning {
    border-color: #f1928d !important;
    color: #f1928d !important;
}

.swal2-html-container p{
        color: #595959 !important;
    }
    .swal2-html-container strong{
        color: #F1928D !important;
    }
    .swal2-popup.swal2-toast * {
        color: #ffffff !important;
    }

@media only screen and (min-width: 300px) and (max-width: 884px) {
        .perfil-report-modal label {
            font-size: 14px;
        }

        .perfil-report-modal button {
            font-size: 14px;
        }
    }

.like-icon path {
  width: 8.01px !important;
  height: 8.01px !important;
}

.author-article img {
  width: 19.74px !important;
  height: 19.74px !important;
  margin-top: -5px;
  margin-bottom: -5px;
}

.titulo-article {
  min-height: 0px !important;
}

.resume-article {
  display: flex;
  max-width: 100vw !important;
  margin-left: 3px;
  -ms-flex-align: center;
}

@media (max-width: 767px) {
  .large {
    width: 100vw !important;
  }

  .short {
    width: 100vw;
  }
}

.fecha-article {
  position: relative;
  margin-bottom: 11px;
}

.fecha-article .edit {
  position: absolute;
  left: -3%;
  top: 10%;
}

.contenidoPerfil {
  display: flex;
  flex-direction: column;
  margin-top: 20px;
}

.contenidoPerfil h3 {
  margin-bottom: 0;
  font-family: 'Roboto';
  font-weight: 600;
  font-size: 33.96px;
}

.contenidoPerfil p {
  font-family: 'Roboto';
  font-weight: 400;
  font-size: 11.93px;
}

.perfil-title {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 4px;
}

.perfil-name-row {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
}

.perfil-username {
  color: grey;
  margin: 0;
}

.verified-icon {
  flex: 0 0 auto;
  display: inline-block;
  vertical-align: middle;
}

.perfil-header h3 {
  font-size: 24px;
  margin: 0;
}

.perfil-info {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
  align-items: center;
  margin-top: 10px;
}

.info-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  border-radius: 12px;
}

.info-number {
    font-size: 24px;
    font-weight: bold;
    margin-right: 5px;
}

.etiqueta-no-verificado {
    background-color: white;
    color: #000000 !important;
    border: 1px solid #F1928D;
    border-radius: 12px;
    padding: 2px 8px;
    font-size: 10px !important;
    font-weight: 500;
    margin-left: 4px;
    vertical-align: middle;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.dark .etiqueta-no-verificado {
    background-color: #3d3838;
}

.info-label {
  font-size: 18px;
  color: grey;
}

@media (min-width: 481px) {
  .perfil-info {
    flex-direction: row;
    justify-content: space-around;
    width: 100%;
    justify-content: left;
    align-items: left;
  }

  .info-number {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 0 0 0;
  }

  .info-item span {
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 9px;
  }
}

@media (max-width: 480px) {
  .perfil-info {
    flex-direction: row;
    justify-content: space-between;
    width: 100%;
  }

  .contenidoPerfil {
    width: 60%;
  }

  .info-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 45%;
  }

  .info-number {
    font-size: 24px;
  }

  .info-label {
    font-size: 18px;
  }
}

.bio-container {
  display: flex;
  margin-bottom: 0%;
  margin-top: 2%;
  margin-left: 20%;
  margin-right: 20%;
  text-align: justify;
  width: 43%;
  justify-content: center;
  align-items: flex-start;
}

.bio-content {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  width: 100%;
}

.bio-container p {
    font-family: 'Roboto', sans-serif;
    font-size: 12.64px;
    margin: 0;
    margin-bottom: 10px;
}

.link-externo-inline {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #e2988f;
    text-decoration: none;
    font-family: 'Roboto', sans-serif;
    font-size: 12.64px;
    font-weight: 500;
    border: 1px solid #e2988f;
    background-color: white;
    padding: 4px 8px;
    border-radius: 10px;
    transition: all 0.3s ease;
    margin-bottom: 0;
    align-self: flex-start;
}

.link-externo-inline:hover {
    background-color: #e2988f;
    color: white;
    text-decoration: none;
}

.dark .link-externo-inline {
    border: 1px solid #e2988f;
    background-color: transparent;
    color: white;
}

.link-externo-inline svg {
  flex-shrink: 0;
  width: 14px;
  height: 14px;
}

.link-text-inline {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  max-width: 250px;
  font-size: 11px;
}

.link-externo-container {
  display: flex;
  justify-content: center;
  margin-top: 10px;
  margin-bottom: 10px;
}

.link-externo {
  display: flex;
  align-items: center;
  gap: 8px;
  color: #e2988f;
  text-decoration: none;
  font-family: 'Roboto', sans-serif;
  font-size: 12.64px;
  padding: 8px 12px;
  border-radius: 8px;
  transition: all 0.3s ease;
  max-width: 300px;
}

.link-externo:hover {
  background-color: #e2988f;
  color: white;
  text-decoration: none;
}

.link-externo svg {
  flex-shrink: 0;
}

.link-text {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  max-width: 250px;
  font-size: 11px;
}

@media (max-width: 480px) {
  .bio-container {
    margin-left: 10%;
    margin-right: 10%;
    width: 80%;
  }
  
  .link-externo-inline {
    font-size: 11px;
    padding: 5px 8px;
    max-width: 200px;
  }
  
  .link-externo-inline svg {
    width: 12px;
    height: 12px;
  }
  
  .link-text-inline {
    max-width: 200px;
    font-size: 10px;
  }
  
  .bio-container p {
    font-size: 11px;
  }
}
.btn-seguir {
  background-color: white;
  color: #e2988f;
  padding: 16px;
  font-size: 11.41px;
  border-radius: 12px;
  width: 80px;
  height: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 2px solid #e2988f;
}

.anclado-link .icon-path {
  transition: fill 0.3s ease;
}

.anclado-link:hover .icon-path {
  fill: #a9a9a9;
  cursor: auto;
}

.image-input {
  object-fit: cover;
}

.archivar-link {
  display: none;
}

.anclado-link {
  margin-left: 500px;
}

.articles__mobile {
  display: none !important;
}

/* Menú de categorías (Perfil) */

#categories-perfil {
  position: relative;
  max-width: 95%;
  width: 100%;
}

#categories-perfil .menu-categories {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 5px;
  padding: 8px 24px;
  background: #f1efe6;
  border: 2px solid #F1928D;
  border-radius: 25px;
  margin: 20px auto;
  max-width: 100%;
  width: 100%;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  overflow-x: auto;
  overflow-y: hidden;
  flex-wrap: nowrap;
  -webkit-overflow-scrolling: touch;
  padding-inline: 5px;
  scroll-padding-inline: 24px;
  scroll-snap-type: x proximity;
}

#categories-perfil .menu-categories.menu-categories--single {
  justify-content: center;
  align-items: center;
  padding-inline: 0;
  gap: 0;
}

#categories-perfil .menu-categories.menu-categories--single::before,
#categories-perfil .menu-categories.menu-categories--single::after {
  display: none;
}

#categories-perfil .menu-categories.menu-categories--single li,
#categories-perfil .menu-categories.menu-categories--single li:last-child {
  margin-right: 0;
}

#categories-perfil .menu-categories::-webkit-scrollbar {
  height: 0;
}

#categories-perfil .menu-categories {
  scrollbar-width: none;
}

#categories-perfil .menu-categories::before,
#categories-perfil .menu-categories::after {
  content: "";
  display: block;
  flex: 0 0 2px;
}

#categories-perfil .menu-categories li {
  list-style: none;
  margin: 0;
  padding: 0;
  scroll-snap-align: start;
  margin-right: 14px;
}

#categories-perfil .menu-categories li:last-child {
  margin-right: 20px;
}

#categories-perfil .menu-categories a {
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  white-space: normal;
  flex: 0 0 auto;
  line-height: 1.3;
  box-sizing: border-box;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 200px;
  min-width: 100px;
  word-break: break-word;
  font-size: 12px;
  padding: 10px 14px;
  border-radius: 8px;
  color: #000000;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
  cursor: pointer;
  height: 32px;
}

/* Ajustes específicos para móvil */
@media (max-width: 767px) {
  #categories-perfil .menu-categories a {
    max-width: 150px; /* ancho controlado en móvil */
    min-width: 90px;
    padding: 5px 4px; /* padding más pequeño */
    font-size: 11px; /* texto más pequeño */
    line-height: 1.2;
  }
}

/* Ajustes para tablets */
@media (min-width: 768px) and (max-width: 1024px) {
  #categories-perfil .menu-categories a {
    max-width: 180px;
    padding: 5px 5px;
  }
}

/* Ajustes para desktop */
@media (min-width: 1025px) {
  #categories-perfil .menu-categories a {
    max-width: 220px; /* ancho controlado en desktop */
    padding: 5px 5px;
  }
}

#categories-perfil .menu-categories a:hover {
  background: rgba(0, 0, 0, 0.05);
}

#categories-perfil .menu-categories a.active-category {
  background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
  color: #ffffff !important;
  box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
}

#categories-perfil .menu-categories a,
#categories-perfil .menu-categories a:visited {
  color: #000000 !important;
}

.dark #categories-perfil .menu-categories {
  background: #2d2d2d;
  border: 2px solid #F1928D;
  box-shadow: 10px 10px 10px rgba(0, 0, 0, 0.3);
}

.dark #categories-perfil .menu-categories a,
.dark #categories-perfil .menu-categories a:visited {
  color: #ffffff !important;
}

.dark #categories-perfil .menu-categories a:hover {
  background: rgba(255, 255, 255, 0.1);
}

.dark #categories-perfil .menu-categories a.active-category {
  background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122));
  color: #ffffff !important;
  box-shadow: 0 2px 8px rgba(241, 146, 141, 0.4);
}

@media (max-width: 480px) {
  #categories-perfil .menu-categories {
    padding-inline: 5px;
    scroll-padding-inline: 16px;
    gap: 5px;
  }
}

@media only screen and (min-width:360px) and (max-width: 884px) {
  .articles__mobile {
    display: block !important;
    width: 90%;
    margin-bottom: 60px;
    padding: 0px 25px 0px 30px;
  }

  .contenidoPerfil {
    text-align: start;
    display: flex;
    margin-top: 0px;
  }

  .perfil-info {
    flex-wrap: nowrap;
    display: flex;
  }

  .profilePic {
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .cabecera-perfil {
    gap: 10px;
  }

  #categories-perfil .menu-categories {
    top: 0px !important;
  }

  .articles__mobile {
    margin-top: 45px !important;
  }

  .anclado-link {
    display: block;
    margin-left: 0px !important;
  }

  .btn-seguir {
    background-color: white;
    color: #e2988f;
    padding: 6px !important;
    font-size: 9px;
    border-radius: 7px;
    width: 55px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #e2988f;
    box-shadow: 0px 3px 3px rgba(0, 0, 0, 0.2);
  }

  .fePu {
    font-size: 5px !important;
    display: flex;
  }

  .publicateTo {
    display: flex;
    flex-direction: row;
    margin-left: auto;
    gap: 5px;
  }

  .mobile-footer-article {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
  }
}

.liked {
  fill: #f1928d;
}

.not-liked {
  fill: #B9B9B9;
}

.saved {
  fill: #f1928d;
}

.not-saved {
  fill: #B9B9B9;
}

body.no-scroll, html.no-scroll, #app.no-scroll {
  overflow: hidden !important;
  height: 100vh;
}
.modal-foto-perfil {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.imagen-grande {
    display: flex;
    align-items: center;
    justify-content: center;
    aspect-ratio: 1 / 1 !important;
    width: auto !important;
    height: 80%;
    border-radius: 10px;
    border: 3px solid #E2988F;
    transition: width 0.5s ease, height 0.5s ease; /* transición suave */
}

@media (max-width: 1200px){
    .imagen-grande {
        height: 60%;
    }
}

@media (max-width: 900px){
    .imagen-grande {
        height: 40%;
    }
}

@media (max-width: 540px){
    .imagen-grande {
        height: auto !important;
        width: 80%;
    }
}

.imagen-wrapper {
  position: relative; 
  width: auto !important;
  transition: width 0.5s ease, height 0.5s ease;
  height: 100%;
  display: inline-block;                 
  top: 10%;
}

.cerrar-modal {
  position: absolute;
  top: 6px;   
  right: 6px;
  width: 20px;  
  height: 20px;
  background: #444;
  border: none;
  border-radius: 50%;
  font-size: 16px;
  color: #d8d8d8ff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
}

@media only screen and (min-width:2000px) and (max-width: 6000px) { .division-article { margin: 10px -15px !important; max-width: calc(100% + 25px) !important; }}

@media only screen and (min-width:1024px) and (max-width: 2000px) { .division-article { margin: 10px -15px !important; max-width: calc(100% + 25px) !important; }}

@media only screen and (min-width:0px) and (max-width: 1024px) { .articles { margin-top: 0px !important; gap: 10px !important; }
.division-article { margin: 10px -15px !important; max-width: calc(100% + 25px) !important; } .container-fecha-editar { height: auto !important; margin-top: 0px !important; }}

@media only screen and (min-width:600px) and (max-width: 940px) { .card-mis-articulos { margin-bottom: 20px !important; margin-top: 0px !important; } .division-article { max-width: calc(100% + 20px) !important; }}

@media only screen and (min-width:0px) and (max-width: 885px) { .card-mis-articulos .resume-article { padding-left: 10px; }}

@media only screen and (min-width:540px) and (max-width: 600px) { .division-article { max-width: calc(100% + 23px) !important; } .card-mis-articulos, .dark .card-mis-articulos { margin-bottom: 0px !important; }}

@media only screen and (min-width:480px) and (max-width: 540px) { .division-article { max-width: calc(100% + 23px) !important; } .card-mis-articulos, .dark .card-mis-articulos { margin-bottom: 0px !important; } }

@media only screen and (min-width:0px) and (max-width: 480px) { .division-article { max-width: calc(100% + 20px) !important; } .card-mis-articulos, .dark .card-mis-articulos { margin-bottom: 0px !important; } }

.report-icon{
    width: 18px !important;
    height: 18px !important;
}

.report-icon path{
    fill: #F1928D !important;
}

/* Estilos para dropdown de 3 puntos - PERFIL */
.perfil-dropdown-toggle {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 40px !important;
    height: 40px !important;
    border-radius: 50% !important;
    border: 1px solid rgba(0, 0, 0, 0.2) !important;
    background: rgba(169, 169, 169, 1) !important;
    color: #ffffff !important;
    cursor: pointer !important;
    transition: border-color 0.2s ease, background 0.2s ease, color 0.2s ease, transform 0.2s ease !important;
    padding: 0 !important;
}

/* Ocultar dropdown por defecto hasta que Vue.js esté listo */
.perfil-dropdown-menu {
    display: none !important;
}

/* Mostrar dropdown solo cuando Vue.js esté listo y la condición sea verdadera */
[v-cloak] .perfil-dropdown-menu {
    display: none !important;
}

/* Clase para mostrar el dropdown cuando Vue.js lo determine */
.perfil-dropdown-menu.show {
    display: block !important;
}

.perfil-dropdown-toggle:hover,
.perfil-dropdown-toggle:focus-visible,
.perfil-dropdown-toggle[aria-expanded="true"] {
    border-color: rgba(245, 125, 118, 0.6) !important;
    background: rgba(245, 125, 118, 0.18) !important;
    color: #ffffff !important;
    outline: none !important;
}

.perfil-dropdown-toggle svg {
    fill: currentColor !important;
    width: 20px !important;
    height: 20px !important;
}

.dark .perfil-dropdown-toggle {
    border: 1px solid rgba(255, 255, 255, 0.22) !important;
    background: rgba(17, 18, 26, 0.45) !important;
    color: #f5f5f7 !important;
}

.dark .perfil-dropdown-toggle:hover,
.dark .perfil-dropdown-toggle:focus-visible,
.dark .perfil-dropdown-toggle[aria-expanded="true"] {
    border-color: rgba(245, 125, 118, 0.6) !important;
    background: rgba(245, 125, 118, 0.18) !important;
    color: #ffffff !important;
    outline: none !important;
}

.perfil-dropdown-menu {
    position: absolute !important;
    top: calc(100% + 8px) !important;
    right: 0 !important;
    background: #ffffff !important;
    border: 1px solid #e5e7eb !important;
    border-radius: 12px !important;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
    min-width: 140px !important;
    z-index: 999999 !important;
    margin-top: 0 !important;
    animation: fadeInUp 0.2s ease-out !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    overflow: hidden !important;
    padding: 10px !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 4px !important;
}

.dark .perfil-dropdown-menu {
    background: rgba(20, 20, 24, 0.94) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    border-radius: 14px !important;
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45) !important;
}

.perfil-dropdown-container {
    position: relative;
    display: inline-block;

}

.swal2-icon.swal2-error {
    color: #F1928D!important;
    border-color: #F1928D!important;
}

.swal2-icon.swal2-error .swal2-x-mark-line-left, .swal2-icon.swal2-error .swal2-x-mark-line-right {
    background-color: #F1928D !important;
}

.perfil-dropdown-item {
    color: #363636!important;
    display: flex !important;
    align-items: center !important;
    padding: 8px 12px;
    text-decoration: none;
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.2s;
    font-size: 14px !important;
    cursor: pointer;
    background: white;
    font-weight: 550;
    gap: 8px !important;
    border-radius: 10px !important;
}

.perfil-dropdown-item:hover {
    background-color:rgb(235, 235, 235) !important;
}

.dark .perfil-dropdown-item {
    color: #ffffff !important;
    background: transparent !important;
    border-bottom: none !important;
}

.dark .perfil-dropdown-item:last-child {
    border-bottom: none !important;
}

.dark .perfil-dropdown-item:hover,
.dark .perfil-dropdown-item:focus-visible {
    background: rgba(245, 125, 118, 0.18) !important;
    color: #ffffff !important;
    outline: none !important;
}

.dark .perfil-dropdown-item svg,
.dark .perfil-dropdown-item .lucide-flag {
    stroke: #ffffff !important;
    fill: none !important;
    color: #ffffff !important;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}


.perfil-report-textarea::placeholder {
    color: #999999 !important;
}

.dark .perfil-report-textarea::placeholder {
    color: #666666 !important;
}

/* Estilos responsive para modal de reporte - PERFIL */
@media (max-width: 768px) {
  .perfil-dropdown-toggle {
    width: 34px !important;
    height: 34px !important;
  }
  
  .perfil-dropdown-toggle svg {
    width: 20px !important;
    height: 20px !important;
  }
  
  .perfil-report-modal {
    padding: 20px !important;
    margin: 10px !important;
    border-radius: 12px !important;
    width: 95vw !important;
    max-width: none !important;
    max-height: 90vh !important;
    overflow-y: auto !important;
  }
  
  .perfil-report-modal h3 {
    font-size: 18px !important;
    margin: 0 0 8px 0 !important;
  }
  
  .perfil-report-modal p {
    font-size: 14px !important;
    margin: 0 0 12px 0 !important;
  }
  
  .perfil-report-option {
    padding: 10px !important;
    font-size: 14px !important;
  }

  .perfil-report-option label {
    font-size: 14px !important;
  }
  
  .perfil-report-close {
    width: 32px !important;
    height: 32px !important;
    font-size: 20px !important;
  }
  
  .perfil-report-textarea {
    min-height: 80px !important;
    font-size: 14px !important;
  }
  
  .perfil-report-buttons {
    gap: 6px !important;
  }
  
  .perfil-report-buttons button {
    padding: 10px 12px !important;
    font-size: 14px !important;
  }
}
.redes-sociales-perfil {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    display: flex;
    justify-content: center;
    width: 100%;
}

.redes-sociales-lista {
    display: flex;
    gap: 16px;
    align-items: center;
    justify-content: center;
}

.red-social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: rgba(241, 146, 141, 0.2);
    color: #F1928D;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 18px;
}

.red-social-link:hover {
    background-color: #F1928D;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(241, 146, 141, 0.3);
}

.red-social-link i {
    font-size: 18px;
}

.svg-icon {
    width: 1.5em;
    height: .5em;
    display: block;
    background-color: currentColor;
    mask-repeat: no-repeat;
    mask-position: center;
    mask-size: contain;
    -webkit-mask-repeat: no-repeat;
    -webkit-mask-position: center;
    -webkit-mask-size: contain;
}

.red-social-link .svg-icon {
    width: 1.5em;
    height: 1.5em;
}

.svg-icon--wattpad {
    mask-image: url('<?php echo $ref_rel; ?>assets/images/wattpad-icon-logo.svg');
    -webkit-mask-image: url('<?php echo $ref_rel; ?>assets/images/wattpad-icon-logo.svg');
    mask-size: 70%;
    -webkit-mask-size: 70%;
}

.svg-icon--onlyfans {
    mask-image: url('<?php echo $ref_rel; ?>assets/images/onlyfans-2.svg');
    -webkit-mask-image: url('<?php echo $ref_rel; ?>assets/images/onlyfans-2.svg');
    mask-size: 70%;
    -webkit-mask-size: 70%;
}

@media (max-width: 768px) {
    .redes-sociales-lista {
        gap: 12px;
    }
    
    .red-social-link {
        width: 36px;
        height: 36px;
        font-size: 16px;
    }
    
    .red-social-link i {
        font-size: 16px;
    }

    .red-social-link .svg-icon {
        width: 0.85em;
        height: 0.85em;
    }
}
/* --- ESTILOS REDISEÑO PERFIL  --- */

:root {
    --pink-accent: #E2988F;
    --bg-card: transparent; 
    --text-main: #555555; 
    --text-muted: #777777; 
    --text-title: #333333;
    
    --border-color: #555555; 
}

body.dark {
    --text-main: #e0e0e0;
    --text-muted: #aaaaaa;
    --text-title: #ffffff;
    --border-color: #777777;
}

.profile-new-container {
    width: 100%;
    max-width: 950px;
    margin: 20px auto;
    font-family: 'Roboto', sans-serif;
}


.profile-card {
    display: flex;
    flex-direction: row;
    border: 4px solid var(--pink-accent); 
    border-radius: 25px;
    padding: 30px;
    background-color: var(--bg-card);
    gap: 30px;
    align-items: flex-start;
    position: relative;
}

/* Avatar */
.profile-avatar-section {
    flex-shrink: 0;
}

.avatar-new-wrapper {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    border: 4px solid var(--pink-accent);
    overflow: hidden;
    cursor: pointer;
    background-color: #333;
}

.avatar-new-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}


.profile-info-section {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    width: 100%;
}

.profile-header-row {
    margin-bottom: 10px;
    text-align: left;
}

.profile-name-lg {
    font-family: 'Times New Roman', serif;
    font-size: 1.8rem;
    color: var(--text-title); 
    margin: 0;
    line-height: 1.1;
    font-weight: normal;
    display: flex;
    align-items: center;
    gap: 0px;
}

.profile-username-sm {
    font-size: 0.8rem;
    color: var(--text-muted) !important; 
    margin: 2px 0 0 0;
    opacity: 0.9;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
}

.profile-bio-text {
    font-size: 0.8rem;
    color: var(--text-main) !important;
    line-height: 1.5;
    margin-bottom: 15px;
    max-width: 90%;
    text-align: left;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
}

/* Redes Sociales */
.profile-socials-row {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.social-icon-new {
    color: var(--text-muted);
    font-size: 1.3rem;
    text-decoration: none;
    transition: color 0.3s;
    display: flex;
    align-items: center;
}

.social-icon-new:hover {
    color: var(--pink-accent);
}

.social-icon-new .svg-icon {
    width: 1.3em;
    height: 1.3em;
    background-color: currentColor;
}

/* Botones y Estadísticas */
.profile-actions-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
}

.stat-pill {
    background-color: var(--pink-accent);
    color: #ffffff;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 500;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    display: inline-flex;
    align-items: center;
    cursor: default;
}

/* Botón Seguir (Relleno Rosa) */
.btn-follow-new {
    background-color: var(--pink-accent);
    color: #ffffff;
    border: none;
    padding: 8px 24px;
    border-radius: 20px;
    font-weight: 500;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    cursor: pointer;
    font-size: 0.8rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.3s;
}

.btn-follow-new:hover {
    background-color: #d17d74;
}


.btn-following-new {
    background: linear-gradient(to bottom, rgba(226, 152, 143, 0.15), rgba(226, 152, 143, 0.35));
    border: 1px solid var(--pink-accent);
    color: var(--pink-accent);
    padding: 7px 24px;
    border-radius: 20px;
    font-weight: 600;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    cursor: pointer;
    font-size: 0.8rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
}

.btn-following-new:hover {
    background: var(--pink-accent);
    color: #ffffff;
}

.btn-options-square {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    color: var(--text-muted);
    transition: all 0.3s ease;
    background: transparent;
    cursor: pointer;
}

.btn-options-square:hover {
    border-color: var(--pink-accent);
    color: var(--pink-accent);
}

.perfil-dropdown-menu {
    position: absolute !important;
    top: calc(100% + 8px) !important;
    right: 0 !important;
    background: #ffffff !important; 
    border: 1px solid #e5e7eb !important;
    border-radius: 12px !important;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
    min-width: 140px !important;
    z-index: 999999 !important;
    padding: 10px !important;
    display: flex; 
    flex-direction: column !important;
    gap: 4px !important;
}

body.dark .perfil-dropdown-menu {
    background: #333333 !important;
    border-color: #555 !important;
}

.perfil-dropdown-item {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    padding: 10px 15px;
    text-align: left;
    background: none;
    border: none;
    color: var(--text-main);
    cursor: pointer;
    font-size: 14px;
    font-family: 'Roboto', sans-serif;
}

.perfil-dropdown-item:hover {
    background-color: rgba(226, 152, 143, 0.2);
    color: var(--pink-accent);
}


.profile-nav-tabs {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 50px; 
    margin-bottom: 0px; 
    border-top: none;
    padding-top: 0;
    flex-wrap: wrap;
}

.nav-tab-btn {
    background: transparent;
    border: 1px solid var(--border-color); 
    color: var(--text-main);
    padding: 10px 24px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.8rem;
    font-weight: 500;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    transition: all 0.3s ease;
}

.nav-tab-btn:hover {
    border-color: var(--pink-accent);
    color: var(--text-main);
}

.nav-tab-btn.active {
    background-color: var(--pink-accent);
    color: #ffffff;
    border-color: var(--pink-accent);
    font-weight: 500;
}

.dropdown-container-relative {
    display: inline-block;
}

.categories-btn-trigger {
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
}

.categories-btn-trigger.active-trigger {
    border-color: var(--pink-accent);
    color: var(--pink-accent);
}

.categories-dropdown-menu {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 220px;
    background-color: #ffffff;
    border: 1px solid var(--pink-accent);
    border-radius: 12px;
    padding: 8px 0;
    z-index: 100;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

body.dark .categories-dropdown-menu {
    background-color: #363636;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

.categories-dropdown-menu ul {
    list-style: none; margin: 0; padding: 0;
}

.categories-dropdown-menu li span {
    padding: 10px 15px;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--text-main);
    font-size: 0.8rem;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";;
    transition: background 0.2s;
}

.categories-dropdown-menu li:hover {
    background-color: rgba(241, 146, 141, 0.1);
    color: var(--pink-accent);
}

@media (max-width: 1022px) {
  
.profile-new-container {
        width: 92% !important; 
        margin-left: auto !important; 
        margin-right: auto !important; 
    }

    .profile-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 20px;
    }
    .profile-info-section, .profile-header-row, .profile-bio-text {
        align-items: center;
        text-align: center;
    }
    .profile-name-lg {
        justify-content: center;
        font-size: 1.5rem;
    }
    .profile-socials-row, .profile-actions-bar {
        justify-content: center;
    }
    .categories-dropdown-menu {
        left: 50%;
        transform: translateX(-50%);
        right: auto;
    }
}

/* --- ESTILOS PERFIL OFICIAL (OFICIAL = 2) - DISEÑO CENTRADO --- */
.profile-oficial-2 .profile-card {
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 40px 30px;
    gap: 0;
}

.profile-oficial-2 .profile-avatar-section-oficial {
    width: 100%;
    display: flex;
    justify-content: center;
    margin-bottom: 10px;
}

.profile-oficial-2 .avatar-oficial {
    width: 160px;
    height: 160px;
    border: 4px solid var(--pink-accent);
    box-shadow: 0 0 20px rgba(241, 146, 141, 0.3);
}

.profile-oficial-2 .profile-info-section-oficial {
    width: 100%;
    align-items: center;
    text-align: center;
}

.profile-oficial-2 .profile-header-row-oficial {
    text-align: center;
    margin-bottom: 15px;
    margin-top: 5px;
}

.profile-oficial-2 .profile-name-lg {
    justify-content: center;
    font-size: 2rem;
}

.profile-oficial-2 .profile-username-sm {
    text-align: center;
}

.profile-oficial-2 .profile-bio-text-oficial {
    text-align: center;
    max-width: 100%;
    margin-bottom: 20px;
}

.profile-oficial-2 .profile-socials-row-oficial {
    justify-content: center;
    margin-bottom: 25px;
}

.profile-oficial-2 .profile-actions-bar-oficial {
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
}

.profile-oficial-2 .stat-pill-oficial {
    background-color: var(--pink-accent);
    color: #ffffff;
    padding: 10px 20px;
    font-size: 0.9rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    border-radius: 8px;
}

.profile-oficial-2 .stat-pill-oficial svg {
    flex-shrink: 0;
    width: 16px;
    height: 16px;
}

.profile-oficial-2 .btn-follow-new,
.profile-oficial-2 .btn-following-new {
    border: 1px solid var(--border-color);
}

.profile-oficial-2 .btn-follow-new:hover,
.profile-oficial-2 .btn-following-new:hover {
    border-color: var(--pink-accent);
}

.profile-oficial-2 .btn-options-square {
    border: 1px solid var(--border-color);
    color: var(--text-muted);
}

.profile-oficial-2 .btn-options-square:hover {
    border-color: var(--pink-accent);
    color: var(--pink-accent);
}

.profile-oficial-2 .profile-nav-tabs {
    margin-top: 40px;
    justify-content: center;
}

@media (max-width: 768px) {
    .profile-oficial-2 .profile-card {
        padding: 30px 20px;
    }
    
    .profile-oficial-2 .avatar-oficial {
        width: 140px;
        height: 140px;
    }
    
    .profile-oficial-2 .profile-name-lg {
        font-size: 1.6rem;
    }
}

</style>
    <div id="contenido-loader" class="cargando-message">
      <div class="loader-content">
        <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
        <span>Cargando... <div class="loader"></div></span>
      </div>
    </div>

<main id="perfil" class ="hidden-contenido">
    <div class="todo" id="perfil-app">
        <div class="perfil-titulo" >
            <h1>Perfil<span>.</span></h1>
            <div class="perfil-separador"></div>
        </div>
        <?php include_once $ref_rel . "menu-lateral.php"; ?>
        
        <?php
        if (!isset($_REQUEST["id"])) {
            echo "<script>window.location.replace('" . $ref_rel . "')</script>";
        }
        ?>
        
        <section style="position: relative;" class="main-articulos">
            <!-- <button type="button" class="round" style="padding: 3px; background-color: rgb(241, 146, 141); display: flex; align-items:center; cursor:pointer; position:sticky; bottom:20px; right:10px"   value="Hola" @click="setVisibility()" >
    <svg width='24' viewBox="0 0 200 200">
        <use  href="#vi-images"></use>
    </svg>
    </button> -->
<div class="profile-new-container" :class="{ 'profile-oficial-2': oficial == 2 }">
    
    <div class="profile-card" :class="{ 'profile-card-oficial': oficial == 2 }">
        
        <div class="profile-avatar-section" :class="{ 'profile-avatar-section-oficial': oficial == 2 }">
            <div class="avatar-new-wrapper" :class="{ 'avatar-oficial': oficial == 2 }" @click="expandirFoto">
                <img 
                    :src="fotoPerfil && fotoPerfil !== './assets/images/perfil.svg' ? fotoPerfil : './assets/images/perfil.svg'" 
                    alt="Foto de perfil" 
                    class="avatar-new-img"
                >
            </div>
        </div>

        <div class="profile-info-section" :class="{ 'profile-info-section-oficial': oficial == 2 }">
            
            <div class="profile-header-row" :class="{ 'profile-header-row-oficial': oficial == 2 }">
                <h1 class="profile-name-lg">
                    {{ nombre }}
                    <img v-if="Number(oficial) === 1 || Number(oficial) === 2" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" class="verified-icon" alt="Insignia" style="width:24px; height:24px; vertical-align: middle; margin-left:5px;">
                </h1>
                <p class="profile-username-sm">@{{ user }}</p>
            </div>

            <div class="profile-bio-text" :class="{ 'profile-bio-text-oficial': oficial == 2 }">
                {{ bio || 'Sin descripción disponible.' }}
            </div>

            <div class="profile-socials-row" :class="{ 'profile-socials-row-oficial': oficial == 2 }" v-if="redesSociales && redesSociales.length > 0">
                <a v-for="red in redesSociales" :key="red.ID" :href="red.ENLACE" target="_blank" rel="noopener noreferrer" class="social-icon-new">
                    <template v-if="isSvgIcon(red.ICONO)">
                        <span :class="['svg-icon', getSvgClass(red.ICONO)]"></span>
                    </template>
                    <i v-else :class="red.ICONO"></i>
                </a>
            </div>

            <div class="profile-actions-bar" :class="{ 'profile-actions-bar-oficial': oficial == 2 }">
                
                <template v-if="oficial == 2">
                    <div class="stat-pill stat-pill-oficial">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px; vertical-align: middle;">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216Z"/>
                            <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                        </svg>
                        {{ formatearNumero(totalEscritores) }} Escritores
                    </div>
                    <div class="stat-pill stat-pill-oficial">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px; vertical-align: middle;">
                            <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.81 8.985.936 8 1.783z"/>
                        </svg>
                        {{ formatearNumero(totalBloguisSitio) }} Bloguis
                    </div>
                    <div class="stat-pill stat-pill-oficial" @click="compartirPerfil" style="cursor: pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px; vertical-align: middle;">
                            <path d="M13.5 1a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zM11 2.5a2.5 2.5 0 1 1 .603 1.628l-6.718 3.12a2.499 2.499 0 0 1 0 1.504l6.718 3.12a2.5 2.5 0 1 1-.488.876l-6.718-3.12a2.5 2.5 0 1 1 0-3.256l6.718-3.12A2.5 2.5 0 0 1 11 2.5zm-8.5 4a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm11 5.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/>
                        </svg>
                        Compartir perfil
                    </div>
                </template>
                <template v-else>
                    <div class="stat-pill">
                        {{ totalSeguidores }} Seguidores
                    </div>
                    <div class="stat-pill">
                        {{ totalArticulos }} Bloguis
                    </div>
                </template>

                <?php if (isset($_SESSION['login_blogui']) && $_SESSION['login_blogui'] == true): ?>
                    
                    <button v-if="!seguido" @click="followUser" class="btn-follow-new">
                        <i class="fas fa-user-plus" style="margin-right:5px; font-size: 16px;"></i> Seguir
                    </button>
                    
                    <button v-else-if="seguido === true" @click="unfollowUser" class="btn-following-new">
                        <i class="fas fa-check" style="margin-right:5px; font-size: 16px;"></i> Siguiendo
                    </button>
                    
                    <button v-else-if="seguido === 'bloqueado'" class="btn-following-new" style="opacity: 0.7; cursor: not-allowed;">
                        <i class="fas fa-ban"></i> Bloqueado
                    </button>

                    <div class="perfil-dropdown-container" style="position: relative;" v-if="!isOwnProfile && seguido !== 'bloqueado' && usuario_sesion" v-cloak>
                        <button class="btn-options-square" @click.stop="toggleReportDropdown" :aria-expanded="showReportDropdown">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        
<div v-if="showReportDropdown" class="perfil-dropdown-menu" v-cloak>
    <button @click.prevent="openReportModal(); toggleReportDropdown()" class="perfil-dropdown-item">
        Reportar usuario
    </button>
    <button @click.prevent="confirmarBloqueoPerfil(); toggleReportDropdown()" class="perfil-dropdown-item" style="color: #ff6b6b;">
        Bloquear
    </button>
</div>
                    </div>

                <?php endif ?>

            </div>
        </div>
    </div>

    <div class="profile-nav-tabs">
        <button 
            class="nav-tab-btn active" 
            @click="mostrarDropdownCategorias = false">
            Bloguis 
        </button>

        <div class="dropdown-container-relative" style="position: relative;">
            
            <button class="nav-tab-btn categories-btn-trigger" 
                    :class="{ 'active-trigger': mostrarDropdownCategorias }"
                    @click.stop="mostrarDropdownCategorias = !mostrarDropdownCategorias">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="margin-right: 5px;">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                Categorías
            </button>

            <div class="categories-dropdown-menu" v-show="mostrarDropdownCategorias" @click.stop>
                <ul>
                    <li v-for="cat in menuCategoriasPerfil" 
                        :key="cat.esTodos ? 'todos' : cat.id" 
                        @click="seleccionarCategoriaUsuario(cat.esTodos ? null : cat.id); mostrarDropdownCategorias = false">
                        <span :style="esCategoriaUsuarioActiva(cat.esTodos ? null : cat.id) ? 'color: var(--pink-accent); font-weight: bold;' : ''">
                            {{ cat.titulo }}
                        </span>
                    </li>
                </ul>
                <div v-if="menuCategoriasPerfil.length === 0" style="padding: 10px; text-align: center; color: #999; font-size: 0.85rem;">
                    Sin categorías
                </div>
            </div>
        </div> 
    </div>

</div>

            <section class="articles" >
                        <blogui-articulo class="card-mis-articulos" 
                                :class="[isImparElement(indice), { 'pink-card': index.destacado == 1 }]"                    
                                v-for="(index,indice) in articulos"  
                                :key="index.id"
                                :fecha="index.fecha_publicacion"
                                :fecha-modificacion="index.fecha_modificacion"
                                :fecha-edicion="index.fecha_edicion"
                                :titulo="index.titulo"
                                :autor="index.author.nombre"
                                :ia="index.ia"
                                :contenido=index.contenido
                                :contenido-completo="index.contenidoCompleto" 
                                :likes=index.likes
                                :comentarios=index.comentarios
                                :reads=index.vistas
                                :url="'articulo?id='+index.id+ '&edit=false&contexto=autor&autor_id=' + idUsuario"
                                :perfil=index.author.id
                                :liked=index.isLike
                                :indice="indice"
                                :indice=indice
                                :id=index.id
                                :usuario-id="index.author.id"
                                :save=index.isSave
                                :tiempo="index.time"
                                :foto-perfil="index.author.imagen"
                                :categoria="index.categoria"
                                :biografia-autor="index.author.biografia"
                                :seguidores="index.author.seguidores"
                                :username="index.author.username"
                                :nombre-completo="index.author.nombreCompleto"
                                :insignia="index.author.insignia"
                                :verificado="index.author.verificado">
                                <template v-slot:extra-button>
                         <a class="card-button-pop" :href="`<?php echo $ref_rel?>articulo?id=${index.id}&edit=false&contexto=autor&autor_id=${idUsuario}`" style="margin-left: 10px; text-decoration: none;"></a>
                </template>
                            <blogui-articulo>
            </section>
            <!-- Movile responsive -->
            <section class="articles__mobile editable" style="display: none;">
            <blogui-articulo class="card-mis-articulos" 
                                :class="[isImparElement(indice), { 'pink-card': index.destacado == 1 }]"                    
                                v-for="(index,indice) in articulos"  
                                :key="index.id"
                                :fecha="index.fecha_publicacion"
                                :fecha-edicion="index.fecha_edicion"
                                :titulo="index.titulo"
                                :autor="index.author.nombre"
                                :ia="index.ia"
                                :contenido=index.contenido
                                :contenido-completo="index.contenidoCompleto" 
                                :likes=index.likes
                                :comentarios=index.comentarios
                                :reads=index.vistas
                                :url="'articulo?id='+index.id+ '&edit=false&contexto=autor&autor_id=' + idUsuario"
                                :perfil=index.author.id
                                :liked=index.isLike
                                :indice=indice
                                :id=index.id
                                :usuario-id="index.author.id"
                                :save=index.isSave
                                :tiempo="index.time"
                                :foto-perfil="index.author.imagen"
                                :categoria="index.categoria"
                                :biografia-autor="index.author.biografia"
                                :seguidores="index.author.seguidores"
                                :username="index.author.username"
                                :nombre-completo="index.author.nombreCompleto"
                                :insignia="index.author.insignia"
                                :verificado="index.author.verificado">
                                <template v-slot:extra-button>
                          <a class="card-button-pop" :href="`<?php echo $ref_rel?>articulo?id=${index.id}&edit=false&contexto=autor&autor_id=${idUsuario}`" style="margin-left: 10px; text-decoration: none;"></a>
                </template>
                            <blogui-articulo>
            </section>
        </section>

<div v-if="mostrarImagenGrande" class="modal-foto-perfil" @click.self="cerrarImagenGrande">
  <div class="imagen-wrapper">
    <img :src="fotoPerfil" alt="Foto ampliada" class="imagen-grande" />
    <button class="cerrar-modal" @click="cerrarImagenGrande">✕</button>
  </div>
</div>
<!--Modal de compartir-->
<div id="modal-compartir" class="modal" v-show="mostrarModalGlobal">
            <div class="modal-contenido">
                <h2>Compartir en Redes Sociales</h2>
                <div v-if="privacidadArticuloActual == 2" style="background-color: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 12px; margin-bottom: 15px; text-align: left;">
                    <p style="margin: 0; font-size: 14px; color: #856404;">
                        <strong>⚠️ Artículo Oculto:</strong> Este es un enlace especial con acceso directo. Cualquier persona con este enlace podrá ver el artículo, incluso si no está registrada.
                    </p>
                </div>
                <input type="text" id="input-link" readonly>
                <button class="copy-btn" @click="copiarDesdeModal">Copiar Enlace</button>
            </div>

            <div class="redes-sociales">
                <button @click="compartirRed('whatsapp')" class="btn-red" id="btn-whatsapp">
                    <img src="./assets/images/icono-whatsapp.png" alt="WhatsApp">
                </button>
                <button @click="compartirRed('facebook')" class="btn-red" id="btn-facebook">
                    <img src="./assets/images/icono-facebook2.png" alt="Facebook">
                </button>
                <button @click="compartirRed('instaStories')" class="btn-red" id="btn-facebook">
                    <img src="./assets/images/icono-instagram.png" alt="InstaStories">
                </button>
                <button @click="compartirRed('twitter')" class="btn-red" id="btn-twitter">
                    <img src="./assets/images/icono-twitterx.png" alt="X (Twitter)">
                </button>
                <button @click="compartirRed('telegram')" class="btn-red" id="btn-telegram">
                    <img src="./assets/images/icono-telegram.png" alt="Telegram">
                </button>
                <!-- <button onclick="compartirRed('messenger')" class="btn-red" id="btn-messenger">
                    <img src="./assets/images/icono-messenger.png" alt="Messenger">
                </button>-->
            </div>
            <button class="close-btn" @click="cerrarModal">&times;</button>
        </div>      
        
        <!-- MODAL DE REPORTAR USUARIO -->
        <div v-if="showReportModal" class="report-overlay" @click="closeReportModal" style="position:fixed; inset:0; background:rgba(0,0,0,.5); backdrop-filter:blur(2px); z-index:1000; display:flex; align-items:center; justify-content:center;">
          <div @click.stop class="perfil-report-modal" style="position:relative; width:min(520px,92vw); padding:24px;
                        border-radius:16px; background:#1f1f1f; color:#e5e5e5;
                        border:1px solid rgba(245, 125, 118, 0.3); box-shadow:0 20px 60px rgba(0,0,0,.55);">
            
            <button @click="closeReportModal" class="perfil-report-close"
                    style="position:absolute; right:12px; top:8px; width:36px; height:36px; border:none;
                           border-radius:999px; background:transparent; color:#bdbdbd; font-size:22px; cursor:pointer;">
              ×
            </button>

            <h3>Reportar usuario</h3>
            <p>¿Qué está pasando?</p>
            <p style="font-size:12.5px; opacity:.75; margin:8px 0 16px;">
              Checaremos las normas de la comunidad, así que no te preocupes de escoger la opción perfecta.
            </p>

        <form @submit.prevent="submitReport">
            <!-- Mostrar opciones de reporte -->
            <div v-if="showReportOptions">
                <fieldset style="border:0; padding:0; margin:0 0 18px; display:grid; gap:10px;">
                    
                    <div v-for="opt in reportOptions" :key="opt.value"
                         class="perfil-report-option"
                         @click="selectedReportReason = opt.value; onReasonChange()"
                         style="display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px; background:#232323; border:1px solid rgba(255,255,255,.06); cursor:pointer; width:100%;">
                        
                        <input
                            class="report-radio"
                            type="radio"
                            :id="`reason-usuario-${opt.value}`"
                            name="reason-usuario"
                            :value="opt.value"
                            v-model="selectedReportReason"
                            style="flex:0 0 auto; pointer-events: none;" />
                        <label
                            :for="`reason-usuario-${opt.value}`"
                            style="cursor:pointer; user-select:none; flex-grow: 1;">
                            {{ opt.label }}
                        </label>
                    </div>
                </fieldset>
            </div>

            <!-- Mostrar opción seleccionada con botón volver -->
            <div v-else>
                <div style="margin-bottom: 18px;">
                    <button type="button" @click="volverAOpciones" 
                            style="display:flex; align-items:center; gap:8px; padding:8px 12px; border-radius:8px; background:transparent; color:#bdbdbd; border:1px solid rgba(255,255,255,.1); cursor:pointer; margin-bottom:16px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back">
                            <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                        </svg>
                        Volver
                    </button>
                    
                    <div style="padding:12px; border-radius:10px; background:#232323; border:1px solid rgba(255,255,255,.06);">
                        <div style="display:flex; align-items:center; gap:10px;">
                            <input type="radio" checked disabled style="flex:0 0 auto;" />
                            <label style="font-weight:500;">{{ reportOptions.find(opt => opt.value === selectedReportReason)?.label }}</label>
                        </div>
                    </div>
                </div>

                <!-- Mostrar textarea solo si se seleccionó "Otro" -->
                <div v-if="selectedReportReason === 'other'" style="margin-bottom:18px; width:100%;">
                    <label for="reportDetails" style="display:block; margin-bottom:6px; font-size:14px;">
                        Detalles (obligatorio)
                    </label>
                    <textarea id="reportDetails" class="perfil-report-textarea"
                              v-model="reportDetails"
                              :maxlength="500"
                              placeholder="Describe por qué este usuario infringe las normas (máx. 500 caracteres)"
                              style="width:100%; min-height:80px; padding:10px; border-radius:10px; background:#232323; color:#e5e5e5; border:1px solid rgba(255,255,255,.1); resize:vertical; box-sizing:border-box;"></textarea>
                    <p v-if="reportDetails.trim().length > 0 && reportDetails.trim().length < 10"
                       style="font-size:12px; color:#f1928d; margin-top:6px;">
                        Mínimo 10 caracteres requeridos.
                    </p>
                </div>
            </div>

        <div v-if="!showReportOptions" class="perfil-report-buttons" style="display:flex; justify-content:center; gap:8px; width:100%;">
            <button type="button" @click="closeReportModal" class="perfil-report-cancel-btn"
                    style="padding:10px 14px; border-radius:10px; background:transparent; color:#eaeaea;
                           border:1px solid rgba(255,255,255,.14); cursor:pointer; flex-grow:1;">
              Cancelar
            </button>
            <button type="submit" class="perfil-report-submit-btn"
                    :disabled="!selectedReportReason || (selectedReportReason === 'other' && reportDetails.trim().length < 10) || isSubmittingReport"
                    :style="{
                        padding: '10px 14px',
                        borderRadius: '10px',
                        background: '#f1928d', 
                        color: '#ffffff',
                        border: '1px solid transparent',
                        cursor: 'pointer',
                        flexGrow: '1', 
                        opacity: (!selectedReportReason || (selectedReportReason === 'other' && reportDetails.trim().length < 10) || isSubmittingReport) ? 0.5 : 1
                    }">
              Denunciar
            </button>
        </div>
            </form>
          </div>
        </div>
    </div>
</main>

<?php require_once $ref_rel . "comments.php" ?>
<?php include_once $ref_rel . "articulosVue.php"; ?>
