<?php

// =============== RUTA DE SERVICIOS ==================

$entidad = "webhook/stripe";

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
  $instancia = $database->get("TBL_SUPERADMIN_INSTANCIAS",["ID"], ["CUSTOMER_STRIPE_ID"=> $customer]);
  if($instancia['ID'] != null)
  {
    $response = ["response" => "success", "message" => "Metodo de pago guardado"];
    $database->insert("TBL_SUPERADMIN_METODOS_PAGO", [
      "ID_INSTANCIA" => $instancia['ID'],
      "ID_STRIPE" => $id,
      "TARJETA"=> $tipo,
      "TERMINACION"=> $terminacion,
      "EXPIRACION"=>$expiracion
      ]);    
  }
  print_r(json_encode($response));   
}, $entidad."_stripe_metodo_pago");
//==================PAGO SUCCEEDED ========================
$router->map( 'POST', "$entidad/pago_succeeded/", function(){
    global $stripe,$database;
    $json =	file_get_contents("php://input"); 
    $pago =	json_decode($json); 
    $customer=$pago->data->object->customer;
    $id_pago=$pago->data->object->payment_method;
    $instancia = $database->get("TBL_SUPERADMIN_INSTANCIAS",["ID"], ["CUSTOMER_STRIPE_ID"=> $customer]);
       $in =$stripe->invoices->retrieve(
        $pago->data->object->invoice,
        []
      );
      $instancia=$instancia[ "ID"];
      $database->update("TBL_SUPERADMIN_NOTIFICACIONES", ["ACTIVO" => 0], 
			["ID_INSTANCIA"=>$instancia,"TITULO" =>  ["¡Tu método de pago esta por expirar!","¡Tu suscripción expiro!","¡Tu suscripción a sido cancelada!"]]
		  );
      $metodo_pago = $database->get("TBL_SUPERADMIN_METODOS_PAGO",["ID"], ["ID_STRIPE"=> $id_pago]);
      $metodo_pago=$metodo_pago["ID"];
      $database->insert("TBL_SUPERADMIN_INSTANCIA_HISTORIAL_COBROS", ["ID_INSTANCIA" => $instancia,"STATUS" => "pagado","ID_SUSCRIPCION"=>$in->subscription]);
      
      $stripe->customers->update(
        $customer,
        ['invoice_settings' => ['default_payment_method' => $id_pago]]
      );

      $database->update("TBL_SUPERADMIN_SUSCRIPCIONES_INSTANCIA", 
				[
					"STATUS" => 'activa',
          "FECHA_COBRO" => date("d"), 	
				], 
				["ID_SUSCRIPCION_STRIPE"=> $in->subscription,
        "STATUS[!]" => 'activa']
			);
     // var_dump($database->last());
    $validacion = $database->get("TBL_SUPERADMIN_INSTANCIA_CONTROL_PAGOS",["STATUS", "ID","FECHA"],["FECHA[<=]" => date("Y-m-d"), "STATUS[!]"=>'pagado',"ID_INSTANCIA"=>$instancia,"ID_SUSCRIPCION"=> $in->subscription,"ORDER"=>["FECHA" => "DESC"]]);
    var_dump($database->last());
    if($validacion){
      $database->update(
				"TBL_SUPERADMIN_INSTANCIA_CONTROL_PAGOS", 
				[
					"STATUS" => 'pagado', 
          "FACTURA" => $pago->data->object->invoice,
          "ID_METODO_PAGO"=>$metodo_pago
				], 
				["ID_SUSCRIPCION"=> $in->subscription,
        "FECHA[<>]" =>  [date("Y-m-d",  mktime(0, 0, 0, date("m"), date("d")-15,   date("Y"))), date("Y-m-d")]]);
    }else{
     $COSTO = $database->sum("TBL_SUPERADMIN_INSTANCIA_PRICING_STRIPE", "PRECIO", ["ID_INSTANCIA"=>$instancia]);
     $INSERT = $database->insert("TBL_SUPERADMIN_INSTANCIA_CONTROL_PAGOS", ["ID_INSTANCIA" => $instancia,"STATUS" => "pagado","FECHA" => date("Y-m-d"),"COSTO"=>$COSTO ,  "FACTURA" => $pago->data->object->invoice,"ID_SUSCRIPCION"=> $in->subscription, "ID_METODO_PAGO"=>$metodo_pago]);
    }
    var_dump($validacion);
     
}, $entidad."_stripe_suscripcion_succeded");

//=========Pago_failed============
$router->map( 'POST', "$entidad/pago_failed/", function(){
  global $stripe,$database;
  $json =	file_get_contents("php://input"); 
  $pago =	json_decode($json); 
  $customer=$pago->data->object->customer;
    $instancia = $database->get("TBL_SUPERADMIN_INSTANCIAS",["ID"], ["CUSTOMER_STRIPE_ID"=> $customer]);
    $instancia=$instancia["ID"];
     $in =$stripe->invoices->retrieve(
      $pago->data->object->invoice,
      []
    );
    $database->insert("TBL_SUPERADMIN_INSTANCIA_HISTORIAL_COBROS", ["ID_INSTANCIA"=> $instancia,"STATUS" => "pagado","ID_SUSCRIPCION"=>$in->subscription]);
    $database->update(
      "TBL_SUPERADMIN_INSTANCIA_CONTROL_PAGOS", 
      [
        "STATUS" => 'pagado', 
        "FACTURA" => $pago->data->object->invoice,
        "ID_METODO_PAGO"=>$metodo_pago
      ], 
      ["ID_SUSCRIPCION"=> $in->subscription,
      "FECHA[<>]" =>  [date("Y-m-d",  mktime(0, 0, 0, date("m"), date("d")-15,   date("Y"))), date("Y-m-d")]]
    );
}, $entidad."_stripe_suscripcion_failed");
// ============ SUSCRIPCIÖN EXPIRO ==========================
$router->map( 'POST', "$entidad/suscripcion_exp/", function(){
  global $stripe,$database;
  $json =	file_get_contents("php://input"); 
  $pago =	json_decode($json); 
  $instancia=$suscripcion->data->object->metadata->instancia_id;
  $database->update(
    "TBL_SUPERADMIN_SUSCRIPCIONES_INSTANCIA", 
    [
      "STATUS" => 'expiro', 
    ], 
    ["ID_INSTANCIA"=> $instancia]
  );
}, $entidad."_stripe_suscripcion_exp");
// ======== SUSCRIPCION CANCELADA =================
$router->map( 'POST', "$entidad/suscripcion_cal/", function(){
  global $stripe,$database;
  $json =	file_get_contents("php://input"); 
  $suscripcion =	json_decode($json);   
$instancia=$suscripcion->data->object->metadata->instancia_id;
$database->update(
  "TBL_SUPERADMIN_SUSCRIPCIONES_INSTANCIA", 
  [
    "STATUS" => 'cancelada', 
  ], 
  ["ID_INSTANCIA"=> $instancia] 
);
}, $entidad."_stripe_suscripcion_cal");
?>