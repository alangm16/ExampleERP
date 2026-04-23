<?php 
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => 
                "token: ".$_SESSION["token"]." \r\n"
        ]
    ];
    session_start();
    //$valor ES = AL ID PUBLICO DE QUIEN INICIO SESION
    $valor = $_SESSION["ID"];
    ///OBTIENE EL ID DEL CLIENTE
    $context = stream_context_create($opts);
    $id_cliente = file_get_contents($global_apiserver.'/public/pearo/id_empleado/?id_usuario_publico='.$valor, false, $context);
    $id_cliente_res = json_decode($id_cliente);
    $id_cliente = $id_cliente_res;
    //OBTIENE EL ID DE LA EMPRESA
    $id_empresa = file_get_contents($global_apiserver.'/public/pearo/id_empresa/?id_cliente='.$id_cliente, false, $context);
    $respuesta = json_decode($id_empresa);
    $id_empresa = $respuesta;
    //OBTIENE LOS EMPLEADOS RELACIONADOS CON EL ID DE LA EMPRESA
    $response = file_get_contents($global_apiserver.'/public/pearo/empleados/?id_empresa='.$id_empresa, false, $context);
    $resultado = json_decode($response, true)["data"];
  ?>
            <section class="pt-20">
                <div class="container text-center">
                    <div class="max-w-lg mx-auto mb-12">
                        <h2 class="text-3xl md:text-4xl mt-2 mb-4 font-bold font-heading wow animate__animated animate__fadeInUp animated" data-wow-delay=".3s">
                            Equipo de trabajo
                        </h2>
                        <p class="text-blueGray-400 leading-loose wow animate__animated animate__fadeInUp animated" data-wow-delay=".1s">Esta es una lista de los empleados que estan pertenecen a tu misma empresa</p>
                    </div>
                    <div class="flex flex-wrap -mx-3">
                        <?php foreach($resultado as $key => $value):?>
                            <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-12 hover-up-5 wow animate__animated animate__fadeInUp animated" data-wow-delay=".4s">
                                <i class="fa-regular fa-user fa-4x"></i>
                                <p class="mt-6"><strong class="text-md mb-4"><?=$value['NOMBRE']?></strong></p>
                                <p class="text-gray-400 text-xs mb-4"><strong>E-mail:</strong> <?=$value['EMAIL']?></p>
                                <p class="text-gray-400 text-xs mb-4"><strong>Telefono:</strong> <?=$value['TELEFONO']?></p>
                                <p class="text-gray-400 text-xs mb-4"><strong>Fecha de nacimiento:</strong> <?=$value['FECHA_NACIMIENTO']?></p>
                                <p class="text-gray-400 text-xs mb-4"><strong><?=$value['PERMISOS']?></strong></p>                              
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

     