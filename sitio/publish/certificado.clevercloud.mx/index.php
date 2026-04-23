<?php
/**
 * Sistema de Validación de Certificados
 * Clever Cloud México
 * 
 * Este sistema permite validar la autenticidad de certificados
 * de prácticas profesionales mediante códigos únicos.
 */

// Obtener el módulo solicitado desde $_REQUEST
$modulo = isset($_REQUEST['view']) ? $_REQUEST['view'] : 'inicio';

// Obtener el hash si existe
$hash = isset($_REQUEST['hash']) ? $_REQUEST['hash'] : null;

// Configurar ruta relativa
$ref_rel = "./";
if (in_array($modulo, array("validar"))) {
    $ref_rel = "../"; // This logic might need adjustment based on actual path depth
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="./assets/img/clever/clever-logo.png">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/style.css">
    
    <title>Validación de Certificados - Clever Cloud</title>
    <meta name="description" content="Sistema de validación de certificados de prácticas profesionales de Clever Cloud México">
    
    
</head>
<body>
    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <?php
            // Cargar el módulo correspondiente
            if (file_exists("modules/".$modulo."/".$modulo.".php")) {
                include_once "modules/".$modulo."/".$modulo.".php";
            } else {
                // Página por defecto si no existe el módulo
                echo '<div class="text-center text-white">
                    <h1>Módulo no encontrado</h1>
                    <p>El módulo solicitado no existe.</p>
                    <a href="?view=inicio" class="btn btn-light">Volver al inicio</a>
                </div>';
            }
            ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-4" style="background-color: #2563eb; color: #fff;">
        <div class="container">
            <p>&copy; 2025 Clever Cloud México. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Vue.js -->
    <script src="https://cdn.jsdelivr.net/npm/vue@2.6.14/dist/vue.min.js"></script>
    
    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    
    <!-- Configuración de API -->
    <script src="<?=$ref_rel;?>../../functions/apiserver.js"></script>
    
    <?php
    // Cargar JavaScript del módulo si existe
    if (file_exists("modules/".$modulo."/".$modulo.".js")) {
        echo '<script src="'.$ref_rel.'modules/'.$modulo.'/'.$modulo.'.js"></script>';
    }
    ?>
</body>
</html>
