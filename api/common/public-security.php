<?php 

$TOKEN = "";
$INSTANCIA = "";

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

?>