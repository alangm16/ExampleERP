<?php


function checkDevice() {
    // checkDevice() : checks if user device is phone, tablet, or desktop
    // RETURNS 0 for desktop, 1 for mobile, 2 for tablets
  if (is_numeric(strpos(strtolower($_SERVER['HTTP_USER_AGENT']), "mobile"))) {
    return is_numeric(strpos(strtolower($_SERVER['HTTP_USER_AGENT']), "tablet")) ? 2 : 1 ;
  } else {
    return 0;
  }
}

function getClientType(){
    $deviceType = checkDevice();
    if ($deviceType==0) {
      return "DESKTOP";
    } else if ($deviceType==1) {
      return "MOBILE";
    } else {
      return "TABLET";
    }
}

function getRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

function getUrl(){
    // return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    return $_SERVER[REQUEST_URI];
}



?>