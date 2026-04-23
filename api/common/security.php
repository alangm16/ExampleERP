<?php 

$TOKEN = "";
$INSTANCIA = "";
$USUARIO = "";
$SESION_HASH = "";
$SESION_ID = "";

function valida_instancia()
{
	global $database, $TOKEN, $INSTANCIA;

	$token = getallheaders()["token"];

	if ($token) {
		$intancia = $database->get("TBL_SUPERADMIN_INSTANCIAS", "*", ["HASH"=>$token]);
		if ($intancia) {
			$TOKEN = $token;
			$INSTANCIA = $intancia["ID"];
		}
		else{
			print(json_encode(array('response' => 'error', 'message' => "Token is invalid")));
			die();
		}
	}
	else{
		print(json_encode(array('response' => 'error', 'message' => "No token found")));
		die();
	}
}

function valida_sesion()
{
	global $database, $SESION_HASH, $SESION_ID, $USUARIO;

	$sesion_hash = getallheaders()["sesion"];

	if ($sesion_hash) {
		$sesion = $database->get("TBL_SUPERADMIN_SESIONES", "*", ["HASH"=>$sesion_hash]);
		if ($sesion) {
			$SESION_HASH = $sesion_hash;
			$SESION_ID = $sesion["ID"];
			$heartbeat_time = strtotime($sesion["HEARTBEAT"]);
			$now_time = strtotime("now");
			
			$last_activity_time = ($now_time - $heartbeat_time) / 1000 / 60; //minutes;
			// print_r($now_time . "<br>");
			// print_r($heartbeat_time . "<br>");
			// print_r($last_activity_time . "<br>");

			if (!$sesion["ACTIVA"]) {
				print(json_encode(array('response' => 'error', 'message' => "La sesion esta expirada")));
				die();
			}
			if ($last_activity_time > 15) { //minutes
				$database->update("TBL_SUPERADMIN_SESIONES", ["ACTIVA"=>0], ["ID"=>$SESION_ID]);
				print(json_encode(array('response' => 'error', 'message' => "La sesion ha expirado")));
				die();
			}
			else{ // La sesion sigue activa
				$database->update("TBL_SUPERADMIN_SESIONES", ["HEARTBEAT"=>date("Y-m-d H:i:s")], ["ID"=>$SESION_ID]);
				$USUARIO = $sesion["ID_USUARIO"];
			}
		}
		else{
			print(json_encode(array('response' => 'error', 'message' => "Sesion invalida")));
			die();
		}
	}
	else{
		print(json_encode(array('response' => 'error', 'message' => "No sesion found")));
		die();
	}
}

?>