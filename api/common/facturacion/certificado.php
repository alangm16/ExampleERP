<?php

// ========================================= CERTIFICADO ===========================================

// Ruta al archivo .cer de tu certificado
$ruta_certificado = '';

function get_certificado_factura($certificado_binario)
{
    try
    {

         // Convertir a base64 certificado
        $certificado_base64 = base64_encode($certificado_binario);

        // Convertir el certificado binario a formato PEM
        $certificado_pem = certificado_a_base64PEM($certificado_binario);

        // Analizar el certificado PEM
        $info_certificado = openssl_x509_parse($certificado_pem);

        if (!$info_certificado) 
        {
            return  [
                        "response" => "error",
                        "title" => "Problema al obtener información del certificado",
                        "mensaje" => "No se pudo analizar el certificado. Asegúrate de que sea un certificado válido.",
                        "codigo" => "CER-INT-004"
                    ];
        }

        //Obtener el número de serie del certificado
        $numero_serie_certificado = $info_certificado['serialNumberHex'];
        if (!$numero_serie_certificado)
        {
            return  [
                        "response" => "error",
                        "title" => "Problema al obtener información del certificado",
                        "mensaje" => "No se pudo obtener el número de certificado del certificado.",
                        "codigo" => "CER-INT-005"
                    ];
        }

        //Obtener el número del certificado
        $numero_certificado = obtener_numero_certificado($numero_serie_certificado);

        return  [
                    "response" => "success",
                    "mensaje" => "Certificado procesado correctamente",
                    "data" =>   [
                                    "CERTIFICADO_BASE64" => $certificado_base64,
                                    //"CERTIFICADO_PEM" => $certificado_pem,
                                    "NUMERO_CERTIFICADO" => $numero_certificado,
                                    //"NUMERO_SERIE_CERTIFICADO" => $numero_serie_certificado,
                                ]
                ];
    }
    catch (Exception $e)
    {
        return  [
                    "response" => "error",
                    "title" => "Error general al procesar el certificado",
                    "mensaje" => $e->getMessage(),
                    "codigo" => $e->getCode()
                ];
    }
}

function certificado_a_base64PEM($certificado_binario) {
    // Convierte el certificado binario a formato PEM
    $certificado_pem = '-----BEGIN CERTIFICATE-----' . PHP_EOL;
    $certificado_pem .= chunk_split(base64_encode($certificado_binario), 64, PHP_EOL);
    $certificado_pem .= '-----END CERTIFICATE-----' . PHP_EOL;
    return $certificado_pem;
}

function obtener_numero_certificado($numero_certificado){
    $pares = str_split($numero_certificado, 2);

    foreach ($pares as &$par)
        $par = substr($par, 1);

    $numero = implode('', $pares);

    return $numero;
}
?>