<?php 

$entidad = "private/repository";

// =============== UPLOAD NUBEPRIVADA  =================

$router->map( 'POST', "$entidad/upload/nubeprivada/", function(){
	global $database, $TOKEN, $INSTANCIA, $global_repopath;

	$output_dir = $global_repopath."/nubeprivada";
	
	if(!empty($_FILES))
	{
		$ret = array();
		$response= array();
		
		
		$error =$_FILES["file"]["error"];
		//You need to handle  both cases
		//If Any browser does not support serializing of multiple files using FormData() 
		if(!is_array($_FILES["file"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
	 	 	$fileName = md5(date("YmdHis") . $fileName).".".$ext;
	 		$moved = move_uploaded_file($_FILES["file"]["tmp_name"],$output_dir."/".$fileName);
	 		if ($moved) {

	 			print_r($_POST["padre"]);
				$insert_carpeta_archivo = new InsertDBOperation("TBL_NUBEPRIVADA_ARCHIVOS", []);
				$insert_carpeta_archivo->add_external_value("ID_PADRE", $_POST["padre"]);
				$insert_carpeta_archivo->add_external_value("NIVEL", $_POST["nivel"]);
				$insert_carpeta_archivo->add_external_value("TIPO", $ext);
				$insert_carpeta_archivo->add_external_value("NOMBRE", $_FILES["file"]["name"]);
				$insert_carpeta_archivo->add_external_value("PESO", $_FILES["file"]["size"]);
				$insert_carpeta_archivo->add_external_value("FILENAME", $fileName);
				$insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
				$response = $insert_carpeta_archivo->execute();

	 			$response["response"] = "ok";
		    	$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;
			  	echo json_encode($response);
	 		}
	    	else{
	    		$response["response"] = "error";
		    	$response["message"] = "No se guardó el archivo";
		    	$response["error"] = $error;
			  	echo json_encode($response);
	    	}
		}
		else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			$response["error"] = $error;
		  	echo json_encode($response);
			die();
		
		}
	   
	 }
}, $entidad."_upload_nubeprivada");


// =============== UPLOAD NUBEPUBLICA  =================

$router->map( 'POST', "$entidad/upload/nubepublica/", function(){
	global $database, $TOKEN, $INSTANCIA, $global_repopath;

	$output_dir = $global_repopath."/nubepublica";
	
	if(!empty($_FILES))
	{
		$ret = array();
		$response= array();
		
		
		$error =$_FILES["file"]["error"];
		//You need to handle  both cases
		//If Any browser does not support serializing of multiple files using FormData() 
		if(!is_array($_FILES["file"]["name"])) //single file
		{
			$ext = pathinfo($_FILES["file"]["name"], PATHINFO_EXTENSION);
	 	 	$fileName = md5(date("YmdHis") . $fileName).".".$ext;
	 		$moved = move_uploaded_file($_FILES["file"]["tmp_name"],$output_dir."/".$fileName);
	 		if ($moved) {

	 			print_r($_POST["padre"]);
				$insert_carpeta_archivo = new InsertDBOperation("TBL_NUBEPRIVADA_ARCHIVOS", []);
				$insert_carpeta_archivo->add_external_value("ID_PADRE", $_POST["padre"]);
				$insert_carpeta_archivo->add_external_value("NIVEL", $_POST["nivel"]);
				$insert_carpeta_archivo->add_external_value("TIPO", $ext);
				$insert_carpeta_archivo->add_external_value("NOMBRE", $_FILES["file"]["name"]);
				$insert_carpeta_archivo->add_external_value("PESO", $_FILES["file"]["size"]);
				$insert_carpeta_archivo->add_external_value("FILENAME", $fileName);
				$insert_carpeta_archivo->add_external_value("ID_INSTANCIA", $INSTANCIA);
				$response = $insert_carpeta_archivo->execute();

	 			$response["response"] = "ok";
		    	$response["message"] = "El archivo se ha guardado correctamente";
				$response["filename"] = $fileName;
			  	echo json_encode($response);
	 		}
	    	else{
	    		$response["response"] = "error";
		    	$response["message"] = "No se guardó el archivo";
		    	$response["error"] = $error;
			  	echo json_encode($response);
	    	}
		}
		else  //Multiple files, file[]
		{
			$response["response"] = "error";
			$response["message"] = "No se aceptan multiples archivos";
			$response["error"] = $error;
		  	echo json_encode($response);
			die();
		
		}
	   
	 }
}, $entidad."_upload_nubepublica");

// =============== UPLOAD FILE BY NAME IN DIRECTORIO  ==================

	$router->map('POST', "$entidad/upload_by_name_dir/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$output_dir = $global_repopath . "/public";

		if(isset($_FILES["myFile"])){
			$response = array();

			if(!is_array($_FILES["myFile"]["name"])){
				set_time_limit(0);

				// DEFAULT NAME
				$file = $_FILES["myFile"]["name"];

				// CHANGE NAME
				if (isset($_REQUEST["name"]) && $_REQUEST["name"] != "") {
					$file = $_REQUEST["name"];
				}

				// VALIDATE NAME
				if ($file == "") {
					$response["response"] = "error";
					$response["message"] = "No se pudo guardar el archivo";
					echo json_encode($response);
					die();
				}

				// FORMAT NAME
				$fileName = str_replace(" ", "_", $file);
				$ext = pathinfo($fileName, PATHINFO_EXTENSION);
				$fileName = str_replace(".webp", "", $fileName);
				$fileName = str_replace(".png", "", $fileName);
				$fileName = str_replace(".jpg", "", $fileName);
				$fileName = str_replace(".jpeg", "", $fileName);
				$fileName = $fileName . "_directorio_del_maiz_" . md5(date("YmdHisu").uniqid()) . "." . $ext;

				// CHECK IF FILE EXISTS
				if (file_exists($output_dir . "/" . $fileName)) {
					$response["response"] = "error";
					$response["message"] = "El archivo ya existe";
					echo json_encode($response);
					die();
				}

				$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

				if ($moved) {
					$response["response"] = "ok";
					$response["message"] = "El archivo se ha guardado correctamente";
					$response["filename"] = $fileName;
					echo json_encode($response);
				} else {
					$response["response"] = "error";
					$response["message"] = "No se guardó el archivo";
					echo json_encode($response);
				}
			} else {
				$response["response"] = "error";
				$response["message"] = "No se aceptan multiples archivos";
				echo json_encode($response);
				die();
			}
		}
	}, $entidad."upload_by_name_dir");

// =============== UPLOAD FILE BY NAME IN BLOG  ==================

	$router->map('POST', "$entidad/upload_by_name_blog/", function(){
		global $database, $TOKEN, $INSTANCIA, $global_repopath;

		$output_dir = $global_repopath . "/public";

		if(isset($_FILES["myFile"])){
			$response = array();

			if(!is_array($_FILES["myFile"]["name"])){
				set_time_limit(0);

				// DEFAULT NAME
				$file = $_FILES["myFile"]["name"];

				// CHANGE NAME
				if (isset($_REQUEST["name"]) && $_REQUEST["name"] != "") {
					$file = $_REQUEST["name"];
				}

				// VALIDATE NAME
				if ($file == "") {
					$response["response"] = "error";
					$response["message"] = "No se pudo guardar el archivo";
					echo json_encode($response);
					die();
				}

				// FORMAT NAME
				$fileName = str_replace(" ", "_", $file);
				$ext = pathinfo($fileName, PATHINFO_EXTENSION);
				$fileName = str_replace(".webp", "", $fileName);
				$fileName = $fileName . "_blog_" . md5(date("YmdHisu").uniqid()) . "." . $ext;

				// CHECK IF FILE EXISTS
				if (file_exists($output_dir . "/" . $fileName)) {
					$response["response"] = "error";
					$response["message"] = "El archivo ya existe";
					echo json_encode($response);
					die();
				}

				$moved = move_uploaded_file($_FILES["myFile"]["tmp_name"], $output_dir . "/" . $fileName);

				if ($moved) {
					$response["response"] = "ok";
					$response["message"] = "El archivo se ha guardado correctamente";
					$response["filename"] = $fileName;
					echo json_encode($response);
				} else {
					$response["response"] = "error";
					$response["message"] = "No se guardó el archivo";
					echo json_encode($response);
				}
			} else {
				$response["response"] = "error";
				$response["message"] = "No se aceptan multiples archivos";
				echo json_encode($response);
				die();
			}
		}
	}, $entidad."upload_by_name_blog");
