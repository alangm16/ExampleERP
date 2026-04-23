<?php
// =============== RUTA DE SERVICIOS ==================
$entidad = "webhook/golfhub";

//================== MERCADO PAGO NOTIFICACIONES ========================
$router->map('POST', "$entidad/notificaciones/[a:notificacion]/", function($notificacion){
    global $database;

    $data = file_get_contents("php://input");
    $obj_data = json_decode($data,true);

    if($database->has("TBL_CUSTOM_GOLFHUB_RESERVACIONES", ["NOTIFICACION" => $notificacion]) ) {
        $INSTANCIA = $database->get("TBL_CUSTOM_GOLFHUB_RESERVACIONES", "ID_INSTANCIA", ["NOTIFICACION" => $notificacion]);
        $golfhub_access_token = $database->get("TBL_SUPERADMIN_INSTANCIA_CONFIG", "VALUE", 
        ["ID_INSTANCIA" => $INSTANCIA, "KEY" => "AccessToken"]);
        
        MercadoPago\SDK::setAccessToken($golfhub_access_token);
        switch($obj_data["type"]) {
            case "payment":
                $payment = MercadoPago\Payment::find_by_id($obj_data["data"]["id"]);
                // guarda el ID del pago
                $database->update("TBL_CUSTOM_GOLFHUB_RESERVACIONES", ["ID_PAGO" => $obj_data["data"]["id"]], ["NOTIFICACION" => $notificacion]);
                $status = "";
                // pago aprovado y acreditado
                if($payment->status == "approved") {
                    $status = "pagada";
                }
                // pago pendiente
                else if($payment->status == "in_process" || $payment->status == "in_mediation"){
                    $status = "pago pendiente";
                }
                // pago no acreditado
                else if($payment->status == "rejected" || $payment->status == "cancelled" || $payment->status == "refunded" || $payment->status == "charged_back") {
                    $status = "pago rechazado";
                }
                if($status !== "") {
                    $database->update("TBL_CUSTOM_GOLFHUB_RESERVACIONES", ["STATUS" => $status, "FECHA_ACTUALIZACION" => date('Y-m-d H:i:s')], ["NOTIFICACION" => $notificacion]);
                }
                
                break;
            default:
                break;
        }
    }
}, $entidad."_custom_golfhub_mercadopago_notificaciones");

?>