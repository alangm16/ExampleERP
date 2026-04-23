	<style>
	#ul-header-page {
			visibility: hidden;
		}

	.recuperar{
	display: grid !important;
	}
	.recuinput{
		font-size: 16px !important;
		font-weight: normal !important;
		background: rgba(57, 57, 57, 0.07) !important;
		margin:center !important;
		margin-left: 295px !important;
		width:560px !important; 
		height: 68px !important;
		border: none !important;
		padding: 0 30px !important;

	}
	.login .container h1 {
		text-align: center;
		margin-top: 200px !important;
		font-size: 35px !important;
		font-weight: bolder !important;
	}

	.login .container{
		text-align: center;

	}
	.poppins-medium {
	font-family: Poppins Medium;
	}
	.poppins-regular {
	font-family: Poppins Regular;
	}
	.swal2-title{
		font-family: Poppins Regular !important;
		}
	.swal2-content{
		font-family: Poppins Regular !important;
	}
	.swal2-confirm{
		font-family: Poppins Regular !important;
	}
	</style>


<body>
<div class="preloader">
        <div class="preloader_image"></div>
    </div>
<div class="parent clearfix" id="vue-content">
    <div class="bg-illustration">
      <!-- <img src="https://i.ibb.co/Pcg0Pk1/logo.png" alt="logo"> -->
    </div>
        <!--====== PAGE TITLE PART START ======-->
    
        <section class="page-title-area bg_cover" style="background-image: url(assets/images/page-title-bg.jpg); padding: 50px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-content">
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!--====== PAGE TITLE PART ENDS ======-->
    <div class="login">
      <div class="container">
        <h1 class="poppins-medium">Recuperar contraseña</h1>    
        <div class="login-form">
          <div class="recuperar">
                <label class="text-center poppins-regular pb-3" for="password1">Escriba su Email para continuar</label>
                  <input class="recuinput poppins-regular"  style="margin-bottom: 25px;" type="text" placeholder="e-mail" v-model="correo">
                <div >
                <div class="col-md-12 text-center" style="margin-bottom: 125px;">
                  <button class="main-btn poppins-medium" type="submit" @click="recuperar()">Recuperar</button>
                </div>
                </div>
          </div>
        </div>    
      </div>
      </div>
  </div>
  <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/compressed.js"></script>
  <script src="assets/js/main.js"></script>
  <script type="text/javascript">
  <?php
  echo "var global_apiserver = '" . $global_apiserver . "'; ";
  echo "var token = '" . $token . "'; ";
  ?>
</script>
</body>





