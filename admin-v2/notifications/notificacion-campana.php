<?php
session_start();
$_SESSION["notificaciones"]["campana"][$_REQUEST["token"]] = false;
?>