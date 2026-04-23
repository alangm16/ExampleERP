<?php

// ========================================= SELLADO =============================================== 

// Obtener sello
function get_firmado_sellado($cadena_original, $llave_binaria, $passsword_clave_privada)
{
    try 
    {
        $ruta_llave_privada_temporal = generar_ruta_temporal();
        $llave_privada_pem = llave_privada_a_base64PEM($llave_binaria);

        /*if (!file_put_contents($ruta_llave_privada_temporal, $llave_privada_pem))
        {
            return  $response = [
                                    "response" => "error",
                                    "title" => "Error con la llave",
                                    "mensaje_error" => "Problema interno al procesar la llave privada", //No se pudo realizar la escritura de la llave en formato PEM
                                    "codigo_error" => "CER-INT-002",
                                ];
        }*/

        //Llave privada en formato PEM
        //$llave_privada_pem = llave_privada_a_base64PEM($llave_binaria);
        $response_sello = generar_sello_digital($cadena_original, $llave_privada_pem, $passsword_clave_privada);

        
        /*if(!unlink($ruta_llave_privada_temporal))
        {
            return  $response = [
                                    "response" => "error",
                                    "title" => "Problema al cerrar proceso firmado",
                                    "mensaje_error" => "Problema interno al procesar cerrar el proceso de firmado de la factura", //No se pudo realizar la escritura de la llave en formato PEM
                                    "codigo_error" => "CER-INT-009",
                                ];
        }*/
        return  $response_sello;
        /*[
            "response" => "success",
            "mensaje" => "ok",
            "codigo" => "ok",
            "data" =>   [
                            "LLAVE_PEM" => $llave_privada_pem,
                            "SELLO_DIGITAL" => $response_sello
                        ]
        ];*/
    }
    catch (Exception $e)
    {
        return  [
            "response" => "error",
            "mensaje" => $e->getMessage(),
            "codigo" => $e->getCode()
        ];
    }

}

// Generar ruta temporal de archivo
function generar_ruta_temporal()
{
    $base = microtime(true) . mt_rand();
    $identificador = md5($base);
    return 'private_key_' . $identificador . ".pem";
}

function llave_privada_a_base64PEM($llave_binaria) {
    // Convierte llave privada en binario a formato PEM
    $llave_formato_pem = '-----BEGIN ENCRYPTED PRIVATE KEY-----' . PHP_EOL;
    $llave_formato_pem .= chunk_split(base64_encode($llave_binaria), 64, PHP_EOL);
    $llave_formato_pem .= '-----END ENCRYPTED PRIVATE KEY-----' . PHP_EOL;
    return $llave_formato_pem;
}

function generar_sello_digital($cadena_original, $llave_privada_pem, $passsword_clave_privada)
{
    //Cargar y liberar la llave privada
    $llave_privada = openssl_pkey_get_private(array($llave_privada_pem, $passsword_clave_privada));
    if (!$llave_privada)
    {
        return  [
            "response" => "error",
            "mensaje_error" => "No se pudo abrir la llave privada, verifique la contraseña o el archivo\n",
            "codigo_error" => "CER-INT-007",
            "error" => openssl_error_string(),
            //"llave" => $llave_privada_pem,
            //"pass" => $passsword_clave_privada
        ];
    }

    // Firma del contenido usando la clave privada
    $firma = null;
    if (!openssl_sign($cadena_original, $firma, $llave_privada, OPENSSL_ALGO_SHA256))
    {
        return  [
            "response" => "error",
            "mensaje_error" => "No se pudo firmar la factura\n",
            "codigo_error" => "CER-INT-008",
        ];
    }

    // Libera la memoria utilizada por la clave privada
    openssl_free_key($llave_privada);

    // Convierte la firma a base64
    $firma_base64 = base64_encode($firma);
    return  [
                "response" => "success",
                "mensaje_error" => "ok",
                "codigo_error" => "ok",
                "data" => ["FIRMA" => $firma_base64]
            ];
}


?>