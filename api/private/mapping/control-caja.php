<?php

// =============== RUTA DE SERVICIOS ==================

    $entidad = "private/control-caja";

//============== CONTROL CAJA ALL MOVIMIENTOS  =========================

    $router->map( 'GET', "$entidad/movimientos/", function(){
                function compara_fecha($a, $b){
                    return strtotime(trim($a['FECHA_CREACION'])) > strtotime(trim($b['FECHA_CREACION']));
                }
        global $database, $INSTANCIA;
        $response = ["response"=>"success", "message"=>"Datos obtenidos", "data" => []];
        $ventas = $database->query(
            "SELECT TIPO_DE_PAGO, IF( EXISTS(SELECT ETIQUETA FROM TBL_CONTROL_CAJA_CONFIGURACION WHERE ID_INSTANCIA=$INSTANCIA),(SELECT ETIQUETA FROM TBL_CONTROL_CAJA_CONFIGURACION WHERE ID_INSTANCIA=$INSTANCIA),'VENTAS')AS TIPO_DE_CAJA,TOTAL AS ENTRADA,'' AS SALIDA, PAGO_DIVIDIDO, PRODUCTOS AS CONCEPTO , FECHA_CREACION FROM TBL_POS_VENTAS  WHERE  (TIPO_DE_PAGO = 'efectivo'
            OR TIPO_DE_PAGO = 'dividido' )  ORDER BY FECHA_CREACION" 
        )->fetchAll();
        $movimientos= $database->select("TBL_CONTROL_CAJA_MOVIMIENTOS", ["[><]TBL_CONTROL_CAJA_ETIQUETAS" => ["TIPO_DE_CAJA" => "ID"]],["NOMBRE(TIPO_DE_CAJA)", " ENTRADA", "SALIDA", "CONCEPTO", "TBL_CONTROL_CAJA_MOVIMIENTOS.FECHA_CREACION"], ['ORDER' => 'FECHA_CREACION']);
        if ($database->error()[1] > 0) {
            $response = ["response"=>"error", "message"=>$database->error()[2]];
            echo (json_encode($response));
            die();
        }
        $movimientos=array_merge($ventas,$movimientos);

        $tipos_de_caja=array();
        $etiquetas=array();
        $movimientos[0]["SALDO"]=0;
       
        usort($movimientos, 'compara_fecha'); //Ordena los datos por fecha de las dos tablas
        
        foreach ($movimientos as $key => $value) {
            $i=0;
            if($value["TIPO_DE_PAGO"]=="efectivo"){ 
                
                if( $tipos_de_caja[$i]== NULL){ $tipos_de_caja[$i]=0.00;  array_push($etiquetas,$value["TIPO_DE_CAJA"]); }
                $tipos_de_caja[$i]= $tipos_de_caja[$i]+$value["ENTRADA"];
                $movimientos[$key]["SALDO"]= $movimientos[$key-1]["SALDO"]+$value["ENTRADA"];
            }else if(($value["TIPO_DE_PAGO"]=="dividido")) {
               
              $dividido=json_decode($value['PAGO_DIVIDIDO']);
               $suma_d=0;
                foreach($dividido as $k => $v){
                    if($v->TIPO_DE_PAGO=="Efectivo")
                   {
                    $tipos_de_caja[$i]= $tipos_de_caja[$i]+$v->PAGO;
                    $suma_d=$suma_d+$v->PAGO;
                   }
                }    
                $movimientos[$key]["ENTRADA"]=$suma_d;
                $movimientos[$key]["SALDO"]=$movimientos[$key-1]["SALDO"]+$suma_d;  
              
            }else {
                $i++;
                if($etiquetas==NULL){
                  
                    
                    array_push($etiquetas,$value["TIPO_DE_CAJA"]);
                    array_push( $tipos_de_caja,0);
                    if($value["ENTRADA"]!=NULL){
                    $tipos_de_caja[$i]= $tipos_de_caja[$i]+$value["ENTRADA"];
                    $movimientos[$key]["SALDO"]=$movimientos[$key-1]["SALDO"]+$value["ENTRADA"]; 
                    }else {$tipos_de_caja[$i]= $tipos_de_caja[$i]-$value["SALIDA"];
                    $movimientos[$key]["SALDO"]=$movimientos[$key-1]["SALDO"]-$value["SALIDA"]; }
                }else{
                    
                   $j=count($etiquetas)+1;
                  
                for($k=0;$k<$j;$k++){
                    
                    $a=$etiquetas[$k];
                    $b=$value["TIPO_DE_CAJA"];
                   
                    if($a == $b){
                       
                        if($value["ENTRADA"]!=NULL){
                            $tipos_de_caja[$k]= $tipos_de_caja[$k]+$value["ENTRADA"];
                            $movimientos[$key]["SALDO"]=$movimientos[$key-1]["SALDO"]+$value["ENTRADA"]; 
                            }else {$tipos_de_caja[$k]= $tipos_de_caja[$k]-$value["SALIDA"];
                            $movimientos[$key]["SALDO"]=$movimientos[$key-1]["SALDO"]-$value["SALIDA"]; }   
                            $k=$j;
                    }else if(count($etiquetas)==$k){
                        array_push($etiquetas,$value["TIPO_DE_CAJA"]);
                        if($value["ENTRADA"]!=NULL){
                            
                            $tipos_de_caja[$k]= $tipos_de_caja[$k]+$value["ENTRADA"];
                            $movimientos[$key]["SALDO"]=$movimientos[$key-1]["SALDO"]+$value["ENTRADA"]; 
                            }else {$tipos_de_caja[$k]= $tipos_de_caja[$k]-$value["SALIDA"];
                            $movimientos[$key]["SALDO"]=$movimientos[$key-1]["SALDO"]-$value["SALIDA"]; }
                            
                    }

                }
                
            }
            }
        }
        $datos=array(array("ETIQUETA"=>$etiquetas[0], "SALDO"=>$tipos_de_caja[0]));
            $j=count($etiquetas);
          
            for ($i=1; $i <$j ; $i++) { 
                $c["ETIQUETA"]=$etiquetas[$i];
                $c["SALDO"]=$tipos_de_caja[$i];
               
                array_push($datos, $c);
            }
         
        $response["etiquetas"]=$datos;
        $response["data"]=$movimientos;
        echo(json_encode($response));

    } );

//================ GET SINGLE CONFIGURACION ================= 
	$get_single_configuracion = new GetByDBOperation("TBL_CONTROL_CAJA_CONFIGURACION");
	$get_single_configuracion->columns = ["MINIMO","MAXIMO"];
	$get_single_configuracion->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/caja_configuracion/", function(){
		global $get_single_configuracion;
		$response = $get_single_configuracion->execute();
		print_r(json_encode($response));
	}, $entidad."_get_single_configuracion");

//================ GET ALL ETIQUETAS ================= 
	$get_all_etiqueta = new GetDBOperation("TBL_CONTROL_CAJA_ETIQUETAS");
	$get_all_etiqueta->columns = ["ID","NOMBRE"];
	$get_all_etiqueta->where = ["ID_INSTANCIA" => $INSTANCIA,"ACTIVO"=>1];
	$router->map( 'GET', "$entidad/caja_etiquetas/", function(){
		global $get_all_etiqueta;
		$response = $get_all_etiqueta->execute();
		print_r(json_encode($response));
	}, $entidad."_get_all_etiqueta");

// =============== INSERT MOVIMIENTOS==================
	
	$insert_movimientos = new InsertDBOperation("TBL_CONTROL_CAJA_MOVIMIENTOS",["CONCEPTO","TIPO_DE_CAJA","ENTRADA","SALIDA"]);
	$insert_movimientos->add_external_value("USUARIO_CREACION", $USUARIO);
    $insert_movimientos->add_external_value("ID_INSTANCIA", $INSTANCIA);
	
	$router->map("POST","$entidad/movimientos/",function() { 

		global $insert_movimientos, $database;

		/* $json =	file_get_contents("php://input");  */
		

		$response = $insert_movimientos->execute();
		print_r(json_encode($response));

	}, $entidad."_insert_movimientos");

// =============== GET CONFIGURACION ==================

    $get_configuracion = new GetByDBOperation("TBL_CONTROL_CAJA_CONFIGURACION");
	$get_configuracion->columns = ["ID","ETIQUETA","MAXIMO","MINIMO"];
	$get_configuracion->where = ["ID_INSTANCIA" => $INSTANCIA];
	$router->map( 'GET', "$entidad/caja-configuracion/", function(){
		global $get_configuracion;
		$response = $get_configuracion->execute();
		print_r(json_encode($response));
	}, $entidad."_get_configuracion");

// =============== INSERT CONFIGURACION==================
	
        $insert_configuracion = new InsertDBOperation("TBL_CONTROL_CAJA_CONFIGURACION",["MAXIMO","MINIMO","ETIQUETA"]);
        $insert_configuracion->add_external_value("ID_INSTANCIA", $INSTANCIA);

        $router->map("POST","$entidad/configuracion/",function() { 

            global $insert_configuracion, $database;

            $json =	file_get_contents("php://input"); 
            $modulo =	json_decode($json); 


            $response = $insert_configuracion->execute();
            print_r(json_encode($response));

        }, $entidad."_insert_configuracion");

// =============== UPDATE CONFIGURACION ==================
        $update_configuracion = new UpdateDBOperation("TBL_CONTROL_CAJA_CONFIGURACION",["MAXIMO","MINIMO","ETIQUETA"],"ID");
        $update_configuracion->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
    
        $router->map("PUT","$entidad/configuracion/", function() {
            
            global $update_configuracion, $database, $INSTANCIA;
    
            

            $response = $update_configuracion->execute();
            print_r(json_encode($response));
    
        }, $entidad."_update_configuracion");
// =============== INSERT ETIQUETA ==================
	
    $insert_etiqueta = new InsertDBOperation("TBL_CONTROL_CAJA_ETIQUETAS",["NOMBRE"]);
    $insert_etiqueta->add_external_value("USUARIO_CREACION", $USUARIO);
    $insert_etiqueta->add_external_value("ID_INSTANCIA", $INSTANCIA);

    $router->map("POST","$entidad/etiqueta/",function() { 

        global $insert_etiqueta, $database;
        $response = $insert_etiqueta->execute();
        print_r(json_encode($response));

    }, $entidad."_insert_etiqueta");
// =============== UPDATE ETIQUETA ==================
    $update_etiqueta = new UpdateDBOperation("TBL_CONTROL_CAJA_ETIQUETAS",["NOMBRE"],"ID");
    $update_etiqueta->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
    

    $router->map("PUT","$entidad/etiqueta/", function() {
        
        global $update_etiqueta, $database, $INSTANCIA;

        

        $response = $update_etiqueta->execute();
        print_r(json_encode($response));

    }, $entidad."_update_etiqueta");
// =============== DELETE ETIQUETA (INACTIVA) ==================
    $delete_etiqueta = new UpdateDBOperation("TBL_CONTROL_CAJA_ETIQUETAS",["ACTIVO"],"ID");
    $delete_etiqueta->add_external_value("USUARIO_ACTUALIZACION", $USUARIO);
    

    $router->map("PUT","$entidad/etiqueta_inactiva/", function() {
        
        global $delete_etiqueta, $database, $INSTANCIA;

        

        $response = $delete_etiqueta->execute();
        print_r(json_encode($response));

    }, $entidad."_delete_etiqueta");


?>