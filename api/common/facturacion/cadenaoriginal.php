<?php

function get_cadena_original($xml)
{
    $ruta_archivo_xsl = "../common/facturacion/cadenaoriginal_4_0.xslt";

    $archivo_xml = new DOMDocument("1.0","UTF-8"); 
    if(!$archivo_xml->loadXML($xml))
    return  [
                "response" => "error",
                "mensaje_error" => 'Error al cargar el archivo XML',
                "codigo_error" => 'COR-001'
            ];

    $archivo_xsl = new DOMDocument();
    //$existe = realpath($ruta_archivo_xsl);
    if(!$archivo_xsl->load($ruta_archivo_xsl))
    return  [
                "response" => "error",
                "mensaje_error" =>'Error al cargar el archivo XSL: '.$existe,
                "codigo_error" => 'COR-002'
            ];

    $procesador_xsl = new XSLTProcessor;
    try
    {
        $procesador_xsl->importStyleSheet($archivo_xsl);
    }
    catch (Exception $e)
    {
        return  [
                    "response" => "error",
                    "mensaje_error" => 'Error al importar la hoja de estilo XSLT: ' . $e->getMessage(),
                    "codigo_error" => 'COR-003'
                ];
    }

    $cadena_original = $procesador_xsl->transformToXML($archivo_xml);
    return  [
        "response" => "success",
        "mensaje_error" => 'ok',
        "codigo_error" => 'ok',
        "CADENA_ORIGINAL" => $cadena_original
    ];
}

?>
