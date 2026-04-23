<?php
    include "conn-apiserver.php";

    

    function sincronizar_productos($ins_kb, $ins_nd, $tkn_i)
    {
        global $global_apiserver;

        $headers = [
            "token: ".$tkn_i
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $global_apiserver."/public/sync/kubotix_to_nodum/productos/?ins_kb=".$ins_kb."&ins_nd=".$ins_nd);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); 

        $response = curl_exec($ch);

        if ($response === false || !isset($response))
        {
            $response = [
                "response" => "error",
                "message" => "Error al ejecutar el servicio de sync de productos: " . curl_error($ch) . "<br> CODIGO HTTP: ". curl_getinfo($ch, CURLINFO_HTTP_CODE)."<br>",
                "instancia" => $headers["token"],
                "fecha_hora" => date('Y-m-d H:i:s')
            ];
            echo $response;
        }
        else
        {
            echo $response;
        }

        curl_close($ch);
    }

    function sincronizar_productos_almacenes($ins_kb, $ins_nd, $alm_k, $alm_n, $tkn_i)
    {
        global $global_apiserver;

        $headers = [
            "token: ".$tkn_i
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $global_apiserver."/public/sync/kubotix_to_nodum/productos_almacenes/?ins_kb=".$ins_kb."&ins_nd=".$ins_nd."&alm_k=".$alm_k."&alm_n=".$alm_n);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); 

        $response = curl_exec($ch);

        if ($response === false || !isset($response))
        {
            $response = [
                "response" => "error",
                "message" => "Error al ejecutar el servicio de sync de productos_almacenes: " . curl_error($ch) . "<br> CODIGO HTTP: ". curl_getinfo($ch, CURLINFO_HTTP_CODE)."<br>",
                "instancia" => $headers["token"],
                "fecha_hora" => date('Y-m-d H:i:s')
            ];
            
            echo $response;
        }
        else
        {
            echo $response;
        }

        curl_close($ch);
    }

    function sincronizar_ordenes_venta()
    {
        global $global_apiserver;

        $headers = [
            "token: 3bc12641be13c769f9098f6951a8aaec"
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $global_apiserver."/public/sync/kubotix_to_nodum/ordenes_venta/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); 

        $response = curl_exec($ch);

        if ($response === false || !isset($response))
        {
            $response = [
                "response" => "error",
                "message" => "Error al ejecutar el servicio de sync de ordenes de venta: " . curl_error($ch) . "<br> CODIGO HTTP: ". curl_getinfo($ch, CURLINFO_HTTP_CODE)."<br>",
                "instancia" => $headers["token"],
                "fecha_hora" => date('Y-m-d H:i:s')
            ];
            
            echo $response;
        }
        else
        {
            echo $response;
        }

        curl_close($ch);
    }

    function sincronizar_catalogos()
    {
        global $global_apiserver;

        $headers = [
            "token: 3bc12641be13c769f9098f6951a8aaec"
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $global_apiserver."/public/sync/kubotix_to_nodum/catalogos/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); 

        $response = curl_exec($ch);

        if ($response === false || !isset($response))
        {
            $response = [
                "response" => "error",
                "message" => "Error al ejecutar el servicio: " . curl_error($ch) . "<br> CODIGO HTTP: ". curl_getinfo($ch, CURLINFO_HTTP_CODE)."<br>",
                "instancia" => $headers["token"],
                "fecha_hora" => date('Y-m-d H:i:s')
            ];
            
            echo $response;
        }
        else
        {
            echo $response;
        }

        curl_close($ch);
    }

    function sincronizar_almacenes()
    {

    }

    function sincronizar_cuentas_por_pagar()
    {
        global $global_apiserver;

        $headers = [
            "token: 3bc12641be13c769f9098f6951a8aaec"
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $global_apiserver."/public/sync/kubotix_to_nodum/cuentas_x_cobrar/");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data)); 

        $response = curl_exec($ch);

        if ($response === false || !isset($response))
        {
            $response = [
                "response" => "error",
                "message" => "Error al ejecutar el servicio de sync de cuentas clientes: " . curl_error($ch) . "<br> CODIGO HTTP: ". curl_getinfo($ch, CURLINFO_HTTP_CODE)."<br>",
                "instancia" => $headers["token"],
                "fecha_hora" => date('Y-m-d H:i:s')
            ];
            
            echo $response;
        }
        else
        {
            echo $response;
        }

        curl_close($ch);
    }

    $opcion_sincronizar = $_REQUEST["op"];
    $almacen_nodum = $_REQUEST["alm_n"];
    $almacen_kubotix = $_REQUEST["alm_k"];
    $instancia_kubotix = $_REQUEST["ins_kb"];
    $instancia_nodum =$_REQUEST["ins_nd"];
    $token_instancia =$_REQUEST["token_ins"];

    switch($opcion_sincronizar)
    {
        case 1:
                sincronizar_productos($instancia_kubotix, $instancia_nodum, $token_instancia);
                break;
        case 2:
                sincronizar_productos_almacenes($instancia_kubotix, $instancia_nodum, $almacen_kubotix, $almacen_nodum, $token_instancia);
                break;
        case 3:
                sincronizar_catalogos();
                break;
        case 4:
                sincronizar_ordenes_venta();
                break;
        case 5:
                sincronizar_cuentas_por_pagar();
                break;
        case 6:
                sincronizar_almacenes();
                break;
        default:
                echo "opción inválida";
                break;
    }

    
?>