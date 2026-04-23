<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "webhook/buzz";

// =============== RUTA DE SERVICIOS ==================

//================= INSERT METODO PAGO ===============
$router->map( 'POST', "$entidad/metodo_pago/", function(){
  global $database;
  $response = ["response" => "error", "message" => "No se pudo insertar el metodo de pago", "errors" => "No s epudo insertar el pago a la BD"];
  $json =	file_get_contents("php://input"); 
  $tarjeta =	json_decode($json); 
  $id=$tarjeta->data->object->id;
  $tipo=$tarjeta->data->object->card->brand;
  $terminacion=$tarjeta->data->object->card->last4;
  $expiracion=$tarjeta->data->object->card->exp_year."-".$tarjeta->data->object->card->exp_month."-".'1';
  $customer=$tarjeta->data->object->customer;
  //$customer ='cus_KJqePP6rm1uLot';
  $instancia = $database->get("TBL_CUSTOM_BUZZ_USUARIOS",["ID","ID_INSTANCIA"], ["CUSTOMER_STRIPE_ID"=> $customer]);
  if($instancia['ID'] != null)
  {
    $response = ["response" => "success", "message" => "Metodo de pago guardado"];
    $database->insert("TBL_CUSTOM_BUZZ_METODOS_PAGO", [
      "ID_INSTANCIA" => $instancia['ID_INSTANCIA'],
      "ID_USUARIO" => $instancia['ID'],
      "ID_STRIPE" => $id,
      "TARJETA"=> $tipo,
      "TERMINACION"=> $terminacion,
      "EXPIRACION"=>$expiracion,
      
      ]);    
  }
  print_r(json_encode($response));   
}, $entidad."_stripe_metodo_pago");

//==================PAGO SUCCEEDED ========================
$router->map( 'POST', "$entidad/pago_succeeded/", function(){
    global $stripe_buzz,$database;
    $json =	file_get_contents("php://input"); 
    $pago =	json_decode($json); 
    $customer=$pago->data->object->customer;
    $id_pago=$pago->data->object->payment_method;
    $instancia = $database->get("TBL_CUSTOM_BUZZ_USUARIOS",["ID","ID_INSTANCIA"], ["CUSTOMER_STRIPE_ID"=> $customer]);
       $in =$stripe_buzz->invoices->retrieve(
        $pago->data->object->invoice,
        []
      );
      $instancia=$instancia[ "ID_INSTANCIA"];
      var_dump($database->last());

      $stripe_buzz->customers->update(
        $customer,
        ['invoice_settings' => ['default_payment_method' => $id_pago]]
      );
      
      $database->update("TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES", 
				[
					"STATUS" => 'activa',
                    "FECHA_INICIO" => date("Y-m-d",  mktime(0, 0, 0, date("m"), date("d"),   date("Y"))), 
                    "FECHA_TERMINO" => date("Y-m-d",  mktime(0, 0, 0, date("m")+1, date("d"),   date("Y"))), 	
				], 
				["ID_SUSCRIPCION_STRIPE"=> $in->subscription,
        "STATUS[!]" => 'activa']
			);
            $database->update("TBL_CUSTOM_BUZZ_USUARIOS", 
            [
                "TIPO" => 'premium',
                
            ], 
            ["CUSTOMER_STRIPE_ID"=> $customer]);
            var_dump($database->last());
     
}, $entidad."_stripe_suscripcion_succeded");

// ============ SUSCRIPCIÓN EXPIRO ==========================
$router->map( 'POST', "$entidad/suscripcion_exp/", function(){
    global $stripe_buzz,$database;
    $json =	file_get_contents("php://input"); 
    $suscripcion =	json_decode($json);
    $response = ["response" => "success", "message" => "Suscripción cambió, pero no expiró"];
    //suscripción expiró
    if($suscripcion->data->object->status == "past_due"){
      $response = ["response" => "success", "message" => "Suscripción expiró"];
      $usuario=$suscripcion->data->object->metadata->usuario_id;

      $database->action(function($database) use ($stripe_buzz, $suscripcion, $usuario, &$response) {
        $database->update("TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES", ["STATUS" => 'congelada'], ["ID_SUSCRIPCION_STRIPE"=> $suscripcion->data->object->id]);
        if ($database->error()[1] > 0) {
          $response = ["response"=>"error", "message" => "Error al actualizar la suscripción", "error"=>$database->error()[2]];
          return false;
        }
        $database->update("TBL_CUSTOM_BUZZ_USUARIOS", ["TIPO" => 'freemium'], ["ID"=> $usuario]);
        if ($database->error()[1] > 0) {
          $response = ["response"=>"error", "message" => "Error al actualizar el usuario", "error"=>$database->error()[2]];
          return false;
        }
        try {
          $stripe_buzz->subscriptions->cancel($suscripcion->data->object->id, []);
        } catch(Exception $e) {
          $response = ["response"=>"error", "message" => "No se actualizaron los registros stripe", "error" => $e];
          return false;
        }
      }); 
    }
    print_r(json_encode($response));
    
  }, $entidad."_stripe_suscripcion_exp");


  // ======== SUSCRIPCION CANCELADA =================
  $router->map( 'POST', "$entidad/suscripcion_cal/", function(){
    global $stripe_buzz,$database;
    $json =	file_get_contents("php://input"); 
    $suscripcion =	json_decode($json);   
    $usuario=$suscripcion->data->object->metadata->usuario_id;
  $database->update(
    "TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES", 
    [
      "STATUS" => 'cancelada', 
    ], 
    ["ID_USUARIO"=> $usuario]
  );
  }, $entidad."_stripe_suscripcion_cal");

// ============ SUSCRIPCIÓN CANCELADA V2 ==========================
  $router->map( 'POST', "$entidad/suscripcion_cancelada/", function(){
    global $stripe_buzz, $database;

    $json =	file_get_contents("php://input"); 
    $suscripcion =	json_decode($json);
    $response = ["response" => "success", "message" => "Suscripción no se cancelo correctamente en la base de datos"];

    //suscripción 
    if($suscripcion->data->object->status == "canceled"){
      $response = ["response" => "success", "message" => "Suscripción se cancelo"];
      $usuario=$suscripcion->data->object->metadata->usuario_id;

      $database->action(function($database) use ($stripe_buzz, $suscripcion, $usuario, &$response) {
        $database->update("TBL_CUSTOM_BUZZ_USUARIOS_SUSCRIPCIONES", ["STATUS" => 'congelada'], ["ID_SUSCRIPCION_STRIPE"=> $suscripcion->data->object->id]);
        if ($database->error()[1] > 0) {
          $response = ["response"=>"error", "message" => "Error al actualizar la suscripción", "error"=>$database->error()[2]];
          return false;
        }
        $database->update("TBL_CUSTOM_BUZZ_USUARIOS", ["TIPO" => 'freemium'], ["ID"=> $usuario]);
        if ($database->error()[1] > 0) {
          $response = ["response"=>"error", "message" => "Error al actualizar el usuario", "error"=>$database->error()[2]];
          return false;
        }
      }); 
    }
    print_r(json_encode($response));
    
  }, $entidad."_stripe_suscripcion_cancel");