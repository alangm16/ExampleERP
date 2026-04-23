<?php
// =============== RUTA DE SERVICIOS ==================
$entidad = "public/covidform";

// ================ INSERT SUBSCRIPTOR =================
	$insert_covid_form_subscriptor = new InsertDBOperation("TBL_CUSTOM_COVID_FORM_SUBSCRIPTORES", ["NOMBRE","PRIMER_APELLIDO","SEGUNDO_APELLIDO","EDAD","GENERO","NACIONALIDAD","EMAIL","TELEFONO","PAIS","ESTADO","CODIGO_POSTAL","PAISES_VISITADOS","CONTACTO_CON_PERSONAS_COVID","PRUEBA_COVID_POSITIVA","SINTOMAS", ]);
	$insert_covid_form_subscriptor->add_external_value("ID_INSTANCIA", $INSTANCIA);
	$router->map('POST',"$entidad/subscriptor/", function() {
		global $insert_covid_form_subscriptor, $database;
		$json = file_get_contents("php://input");
		$subscriptor = json_decode($json);
		if($database->has("TBL_CUSTOM_COVID_FORM_SUBSCRIPTORES",["EMAIL"=>$subscriptor->EMAIL])){
			$response = ["response"=>"error", "message"=>"Existe un subscriptor con el mismo email"];
			print_r(json_encode($response));
			die();
		}
		$response = $insert_covid_form_subscriptor->execute();
		print_r(json_encode($response));
		
	}, $entidad."_insert_covid_form_subscriptor");
?>