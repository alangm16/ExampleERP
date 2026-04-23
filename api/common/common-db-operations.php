<?php

//POST 
class InsertDBOperation
{
	
	private $table;
	private $attributes;
	private $external_value = [];
	public $not_empty_constraint;

	function __construct($table, $attributes)
	{
		$this->table = $table;
		$this->attributes = $attributes;
		// $this->external_value = ["ID_INSTANCIA"=>2, "HOLA"=>"MUNDO"];
	}

	public function add_external_value($column, $value)
	{
		$this->external_value[$column] = $value;
	}

	public function execute()
	{
		global $database;

		$table = $this->table;
		$attributes = $this->attributes;

		$response	=	array(); 
		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 
		// print_r((array)$objeto);

		$total = 1;
		$total_errores	=	0;
		$errores = [];

		
		$to_insert=array_merge($this->external_value, (array)$objeto);
		// var_dump($to_insert);

		$database->insert($table, (array)$to_insert);
		// print_r($database->last());
		
		if ($database->error()[2]) { //error en db
			$total_errores += 1;
			array_push($errores, ["line"=>$i+1, "db_message"=>$database->error()[2]]);
		}

		if ($total_errores > 0) {
			$actualizados = $total - $total_errores;
			if ($actualizados == 0) {
				$response["response"]	=	"error";
				$response["message"]	=	"No se insertaron registros";
				$response["errors"]		=	$errores;
				return $response;
			}
			else{
				$response["response"]	=	"warning";
				$response["message"]	=	"Actualizados $actualizados de $total";
				$response["errors"]		=	$errores;
				return $response;

			}
		}

		$response["response"]	=	"success";
		$response["message"]	=	"Registros insertado correctamente";
		$response["data"]	=	$objeto;
		$response["id"]	=	$database->id();

		return $response;
	}

}

//PUT
class UpdateDBOperation
{
	
	private $table;
	private $attributes;
	private $where;
	public $not_empty_constraint;
	private $external_value = [];

	function __construct($table, $attributes, $where)
	{
		$this->table = $table;
		$this->attributes = $attributes;
		$this->where = $where;
	}

	public function add_external_value($column, $value)
	{
		$this->external_value[$column] = $value;
	}

	public function print_last_query(){
		global $database;
		
		print($database->last());
	}

	public function execute()
	{
		global $database;

		$table = $this->table;
		$attributes = $this->attributes;
		$where = $this->where;

		$response	=	array(); 
		$json 		= 	file_get_contents("php://input"); 
		$objeto 	= 	json_decode($json); 

		$total = 1;
		$total_errores	=	0;
		$errores = [];

		$to_update=array_merge($this->external_value, (array)$objeto);
		// var_dump($to_update);

		$database->update($table, (array)$to_update, [$where=>$objeto->$where]);
		
		if ($database->error()[2]) { //error en db
			$total_errores += 1;
			array_push($errores, ["line"=>$i+1, "db_message"=>$database->error()[2]]);
		}

		if ($total_errores > 0) {
			$actualizados = $total - $total_errores;
			if ($actualizados == 0) {
				$response["response"]	=	"error";
				$response["message"]	=	"No se actualizaron registros";
				$response["errors"]		=	$errores;
				return $response;
			}
			else{
				$response["response"]	=	"warning";
				$response["message"]	=	"Actualizados $actualizados de $total";
				$response["errors"]		=	$errores;
				return $response;

			}
		}

		$response["response"]	=	"success";
		$response["message"]	=	"Registros(s) actualizados(s) correctamente";	

		return $response;
	}

}


//PUT
class UpdateBulkDBOperation
{
	
	private $table;
	private $attributes;
	private $where;
	public $not_empty_constraint;

	function __construct($table, $attributes, $where)
	{
		$this->table = $table;
		$this->attributes = $attributes;
		$this->where = $where;
	}

	public function execute()
	{
		global $database;

		$table = $this->table;
		$attributes = $this->attributes;
		$where = $this->where;

		$response	=	array(); 
		$json 		= 	file_get_contents("php://input"); 
		$arreglo 	= 	json_decode($json); 
		$total		=	count($arreglo);
		$total_errores	=	0;
		$errores = [];

		for ($i=0; $i < $total ; $i++) { 
			$objeto	= $arreglo[$i];
			// var_dump((array)$objeto);
			$database->update($table, (array)$objeto, [$where=>$objeto->$where]);
			// $response["id"] = $database->id();
			if ($database->error()[2]) { //error en db
				$total_errores += 1;
				array_push($errores, ["line"=>$i+1, "db_message"=>$database->error()[2]]);
			}
		}

		if ($total_errores > 0) {
			$actualizados = $total - $total_errores;
			if ($actualizados == 0) {
				$response["response"]	=	"error";
				$response["message"]	=	"No se actualizaron registros";
				$response["errors"]		=	$errores;
				return $response;
			}
			else{
				$response["response"]	=	"warning";
				$response["message"]	=	"Actualizados $actualizados de $total";
				$response["errors"]		=	$errores;
				return $response;

			}
		}

		$response["response"]	=	"success";
		$response["message"]	=	"Registros(s) actualizados(s) correctamente";	

		return $response;
	}

}

//GET
class GetDBOperation
{
	
	private $table;
	public $columns = "*";
	public $where = [];
	public $join = [];
	// public $not_empty_constraint;

	function __construct($table)
	{
		$this->table = $table;
	}

	public function print_last_query(){
		global $database;
		
		print($database->last());
	}

	public function execute()
	{
		global $database;

		$table = $this->table;
		$columns = $this->columns;
		$where = $this->where;
		$join = $this->join;

		
		$response = array(); 
		$data = array(); 
		if (empty($join)) {
			$data = $database->select($table, $columns, $where);	
		}
		else{
			$data = $database->select($table, $join ,$columns, $where);
		}
		
		if ($database->error()[2]) { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Error al intentar obtener datos";
			$response["errors"]		=	$database->error()[2];
			return $response;
		}
		if (! $data ) { //no hay datos
			$response["response"]	=	"error";
			$response["message"]	=	"No se encuentran datos con estos parámetros";
			$response["errors"]		=	"No hay datos para esta combinación de parámetros";
			return $response;
		}

		$response["response"]	=	"success";
		$response["message"]	=	"Datos obtenidos";
		$response["data"]		=	$data;	


		return $response;
	}

}

//GET
class GetByDBOperation
{
	
	private $table;
	public $columns = "*";
	public $where = [];
	public $join = [];
	// public $not_empty_constraint;

	function __construct($table)
	{
		$this->table = $table;
	}

	public function print_last_query(){
		global $database;
		
		print($database->last());
	}

	public function execute()
	{
		global $database;

		$table = $this->table;
		$columns = $this->columns;
		$where = $this->where;
		$join = $this->join;
		
		$response = array(); 
		$data = array(); 
		if (empty($join)) {
			$data = $database->get($table, $columns, $where);	
		}
		else{
			$data = $database->get($table, $join ,$columns, $where);
		}
		
		// print_r($database->last());
		
		if ($database->error()[2]) { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Error al intentar obtener datos";
			$response["errors"]		=	$database->error()[2];
			return $response;
		}
		if (! $data ) { //no hay datos
			$response["response"]	=	"error";
			$response["message"]	=	"No se encuentran datos con estos parámetros";
			$response["errors"]		=	"No hay datos para esta combinación de parámetros";
			return $response;
		}

		$response["response"]	=	"success";
		$response["message"]	=	"Datos obtenidos";
		$response["data"]		=	$data;	

		return $response;
	}

}


class GetGroupByDBOperation
{
	
	private $table;
	public $columns = "*";
	public $where = [];
	public $join = [];
	public $groupby = "";
	// public $not_empty_constraint;

	function __construct($table, $groupby)
	{
		$this->table = $table;
		$this->groupby = $groupby;
	}

	public function execute()
	{
		global $database;

		$table = $this->table;
		$columns = $this->columns;
		$where = $this->where;
		$join = $this->join;
		$groupby = $this->groupby;
		
		$response = array(); 
		$data = array(); 
		if (empty($join)) {
			$data = $database->select($table, $columns, $where);	
		}
		else{
			$data = $database->select($table, $join ,$columns, $where);
		}
		// print_r($database->last());
		
		if ($database->error()[2]) { //error en db
			$response["response"]	=	"error";
			$response["message"]	=	"Error al intentar obtener datos";
			$response["errors"]		=	$database->error()[2];
			return $response;
		}
		if (! $data ) { //no hay datos
			$response["response"]	=	"error";
			$response["message"]	=	"No se encuentran datos con estos parámetros";
			$response["errors"]		=	"No hay datos para esta combinación de parámetros";
			return $response;
		}
		
		$mapeo = array();
		for ($i=0; $i < count($data); $i++) { 
			if (!array_key_exists($data[$i][$groupby], $mapeo)) {
				$mapeo[$data[$i][$groupby]] = array($data[$i]);
			}
			else{
				array_push($mapeo[$data[$i][$groupby]], $data[$i]);
			}
		}

		$response["response"]	=	"success";
		$response["message"]	=	"Datos obtenidos";
		$response["data"]		=	$mapeo;	

		return $response;
	}

}


//Bitácora de operaciones de Vindgroup
class VndOperationLog
{
	private $route;
	private $instance;
	private $user;
	private $private_api;

	function __construct($route, $instance, $user, $private_api)
	{
		$this->route = $route;
		$this->instance = $instance;
		$this->private_api = $private_api;
		$this->user = $user;
	}

	public function execute()
	{
		global $database;

		$table = "TBL_CUSTOM_VINDGROUP_BITACORA_OPERACIONES_BD";
		$request_params = json_encode($_REQUEST);
		if(is_null($request_params)) $request_params = "{}"; //en práctica no se da

		$body_params = file_get_contents("php://input"); 
		//$body_params = $json;
		if(is_null($body_params) || empty($body_params)) $body_params = "{}";

		$response = [];
		$to_insert = ["ID_INSTANCIA" => $this->instance, "SERVICIO_API" => $this->route, "PARAMETROS" => $request_params, "DATOS" => $body_params];

		if($this->private_api) {
			$to_insert["ID_USUARIO"] = $this->user;
		} else {
			$to_insert["ID_TECNICO"] = $this->user;
		}
		$database->insert($table, $to_insert);

		
		if ($database->error()[2]) { //error en db
			$response["response"] = "error";
			$response["bitacora"] = $database->error()[2];
			return $response;
		}

		$response["response"]	=	"success";
		return $response;
	}

}


?>