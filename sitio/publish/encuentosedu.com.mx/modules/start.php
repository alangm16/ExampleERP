<style>
    .elemento-encabezado {
        border-right: 1px solid white;
    }

    .numero-encabezado {
        font-size: 2.4rem;
        margin: 0;
    }

    .texto-encabezado {
        font-size: 1.8rem;
    }

    .tarjeta-texto {
        font-size: 1.6rem;
        font-weight: 300;
    }

    .btn-continuar {
        width: 100%;
        height: 50px;
        background-color: #77bd43;
        color: white;
        border-radius: 5px;
        border: 0px;
        font-size: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-continuar:hover {
        color: white;
    }

    .start-course-button-green {
        background: linear-gradient(135deg, #F89D35 0%, #e88d4f 100%) !important;
        color: white !important;
        border-color: #F89D35 !important;
        box-shadow: 0 4px 15px rgba(248, 157, 53, 0.3) !important;
    }

    .start-course-button-green:hover {
        background: linear-gradient(135deg, #e88d4f 0%, #d87d3f 100%) !important;
        color: white !important;
        border-color: #e88d4f !important;
        box-shadow: 0 6px 20px rgba(248, 157, 53, 0.4) !important;
        transform: translateY(-2px);
    }

    .start-course-card .insight-logo {
        width: 100%;
        height: 380px;
        object-fit: contain;
        object-position: center;
        background-color: #ffffff;
        padding: 20px;
    }

</style>
<?php
        $usuario=$_SESSION['nombre_usuario'];
        $id_usuario=$_SESSION["id_usuario"];
?>
<script>
    <?php echo "var usuario = '$usuario';"; ?>
    <?php echo "var email = '$email';"; ?>
    <?php echo "var id_alumno = '$id_usuario';"; ?>
</script>

<div id="vue-start">
    <section class="start-welcome-section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-12" data-sal="slide-up" data-sal-duration="700">
                    <h1 class="start-welcome-title text-center">¡Bienvenido <?php echo $usuario ?>!</h1>
                </div>
            </div>
        </div>
    </section>
    <section class="start-courses-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="start-courses-title">Tus cursos</h2>
                    <div class="row justify-content-center align-items-stretch" v-for="curso in cursos" :key="curso.ID">
                        <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                            <div class="start-course-card-wrapper">
                                <div class="start-course-card">
                                    <img :src="repo +'/public/'+ curso.IMAGEN" class="card-img-top" :alt="curso.NOMBRE">
                                    <div class="start-course-card-body">
                                        <h6 class="start-course-category">Español</h6>
                                        <h5 class="start-course-title">{{curso.NOMBRE}}</h5>
                                        <p class="start-course-description">
                                            {{curso.RESUMEN}}
                                        </p>
                                        <p class="start-course-progress-text">{{progreso}}% completo</p>
                                        <div class="start-course-progress-bar">
                                            <div class="start-course-progress-bar-fill" role="progressbar" :style="{ width: progreso + '%' }" aria-valuenow="26" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <a @click="setMarker()" :href="'vista-curso?ID_CURSO=' + curso.ID + '&ARTICULO=0-0'" class="start-course-button" v-if="curso.INSCRIPCION == 'pagada'">Continuar</a>
                                        <a class="start-course-button start-course-button-pending" v-if="curso.INSCRIPCION == 'pendiente'">Pago Pendiente</a>
                                        <a href="payment" class="start-course-button" v-if="curso.INSCRIPCION == null">Adquirir</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12 mb-4">
                            <div class="start-course-card-wrapper">
                                <div class="start-course-card">
                                    <img :src="logo_insight_url" class="card-img-top insight-logo" alt="Sitio Insight">
                                    <div class="start-course-card-body">
                                        <h6 class="start-course-category">Español</h6>
                                        <h5 class="start-course-title">Sitio Insight</h5>
                                        <p class="start-course-description">
                                            Insight es una herramienta que impulsa el bienestar socioemocional en el aula.
                                            Completa este formulario y da el primer paso para implementar Insight con tus estudiantes. Al llenarlo, un asesor se pondrá en contacto contigo para acompañarte en la aplicación del cuestionario y ayudarte a integrar el bienestar socioemocional en tu práctica docente.
                                        </p>
                                        <a href="https://forms.gle/ALDfiKpFQ8iyAPxu9" target="_blank" class="start-course-button start-course-button-green">Continuar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
