<?php 
$session_lifetime = 3600 * 1; // 1 hour
// ini_set('session.gc_maxlifetime', $session_lifetime);

session_start();
// echo "Lifetime: " . $session_lifetime . "\n";
// echo "LAST_ACTIVITY: " . $_SESSION['LAST_ACTIVITY'] . "\n";
// echo "Time: " . time() . "\n";
// echo "Time-LAST_ACTIVITY: " . strval(time() - $_SESSION['LAST_ACTIVITY']) . "\n";


// ------ Verifica que el usuario haya iniciado sesión -------
//var_dump($_SESSION);
if ($_SESSION["logged_in"] != "true") {
    $custom = $_SESSION['usuario']->CSS;
    //header("location: ./login/?custom=$custom&nosession");
    if($_REQUEST["view"]=="online" || $_REQUEST["view"]=="clase"){
        echo '<script> window.location = "../login";</script>';
    }else{
    echo '<script> window.location = "./login";</script>';
    }
}

// -----------------------------------------------------------

// ------ Establece un tiempo límite para la sesión -------

if (isset($_SESSION['LAST_ACTIVITY']) && ((time() - $_SESSION['LAST_ACTIVITY']) > $session_lifetime)) { // 3600 * 24 * 2
    // last request was more than 30 minutes ago
    session_unset();     // unset $_SESSION variable for the run-time 
    session_destroy();   // destroy session data in storage
    $custom = $_SESSION['usuario']->CSS;
    header("location: ./login/?custom=$custom&timelimit");
}
$_SESSION['LAST_ACTIVITY'] = time(); // update last activity time stamp

// -----------------------------------------------------------

// ------ Regenera la sesión para evitar ataques de sesión fija -------

if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} else if ((time() - $_SESSION['CREATED']) > 1440) {
    // session started more than 10 minutes ago
    session_regenerate_id(true);    // change session ID for the current session and invalidate old session ID
    $_SESSION['CREATED'] = time();  // update creation time
}

// -----------------------------------------------------------
// $_SESSION["token"] = "7da9ce0ae714de9dc96b0a740aee1cef";
/*
if (isset($_GET["new_token"])){
     $_SESSION["token"] = $_GET["new_token"];
     $opts = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$_SESSION["token"]." \r\n" .
                "sesion: ".$_SESSION["sesion"]."\r\n"
        ]
    ];
    $email = $_SESSION["usuario"]->EMAIL;
    $context = stream_context_create($opts);
    $reponse = file_get_contents(GLOBAL_APISERVER.'/private/usuarios/getbyemail/?email='.$email, false, $context);
    $_SESSION["usuario"] = json_decode($reponse)->data;
    header("location: .");
}*/
?>
  <script type="text/javascript">
          //  const GLOBAL_TOKEN = '<?php echo($_SESSION["token"])?>';
            const GLOBAL_SESION = '<?php echo($_SESSION["sesion"])?>';
        </script>