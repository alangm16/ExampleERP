<?php 
    require "../../../version.php";
    require '../../functions/apicalls.php';
    $token = '10d9666858ddc2e3e2fd935eea52cb30035';
    $opts_post = [
        "http" => [
            "method" => "GET",
            "header" =>
                "token: ".$token." \r\n"
        ]
    ];
    $ref_rel = "./";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="EasyLoan - is the Loan Company Website Template.">
        <meta name="keywords" content="Loan Company, Loan Agency, Students Loan, Car Loan, Home Loan, Loan Product, Personal Loan, Bad credit, Loan Advisor, Financial Website Template, Banking, Loan provider, Bootstrap Template, Landing Page, EasyLoan, Loan HTML Template">
        <meta name="author" content="">

        <title>Workspace Appdel</title>
        <!-- <link rel="shortcut icon" href="<?=$ref_rel;?>assets/img/favicon.ico" type="image/x-icon">
        <link rel="icon" href="<?=$ref_rel;?>assets/img/favicon.ico" type="image/x-icon"> -->
        <link rel="shortcut icon" href="<?=$ref_rel;?>assets/img/logo_appdel.png" type="image/x-icon">
        <link rel="icon" href="<?=$ref_rel;?>assets/img/logo_appdel.png" type="image/x-icon">

        <!-- Bootstrap Core CSS -->
        <link href="<?=$ref_rel;?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../css?family=Poppins:300,400,500,600,700" rel="stylesheet"> 

        <!-- Icon CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/simple-line-icons/css/simple-line-icons.css">

        <!-- Preloader CSS -->
        <link rel="stylesheet" href="<?=$ref_rel;?>assets/css/preloader.css">

        <!-- Custom CSS -->
        <link href="<?=$ref_rel;?>assets/css/custom.css" rel="stylesheet">
        <link href="<?=$ref_rel;?>assets/css/styles.css" rel="stylesheet">

        <!-- Responsive CSS -->
        <link href="<?=$ref_rel;?>assets/css/responsive.css" rel="stylesheet">
        <!-- Variables Clever -->
        <script src="<?php echo $global_sitio_server; ?>/functions/vue.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/axios.min.js"></script>
        <script src="<?php echo $global_sitio_server; ?>/functions/apiserver.js"></script> 
        <script src="<?php echo $global_sitio_server; ?>/functions/sweetalert2.all.min.js"></script> 
        <script>
        <?php echo 'var global_token = "'.$token.'";'; ?>
        </script>  
    </head>
    <body id="page-top">
        <!-- Preloader -->
        <div id="preloader"> 
            <div id="wave"></div>
            </div>
        <div id="mask"></div>
        <!-- End Of Preloader -->
        <?php
        require_once ("header.php");
        if ($_REQUEST["view"] == "")
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        else if (file_exists("modules/".$_REQUEST["view"].".php"))
            include_once "modules/".$_REQUEST["view"].".php";
        else
            echo '<script type="text/javascript">window.location.replace("./inicio");</script>';
        if (file_exists("modules/".$_REQUEST["view"].".js"))
            echo '<script type="text/javascript" src="'.$ref_rel.'modules/'.$_REQUEST["view"].'.js"></script>';
        require_once ("footer.php"); 
        ?>
        <!-- jQuery -->
        <script src="<?php echo $ref_rel;?>assets/jquery/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="<?php echo $ref_rel;?>assets/bootstrap/js/bootstrap.min.js"></script>

        <!-- Plugin JavaScript -->
        <script src="<?php echo $ref_rel;?>assets/js/jquery.easing.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.counterup.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/jquery.waypoints.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/price.slider.js"></script>        

        <!-- Theme JavaScript -->
        <script src="<?php echo $ref_rel;?>assets/js/custom.js"></script>
        <script src="<?php echo $ref_rel;?>assets/js/testimonials.js"></script>
    </body>
</html>