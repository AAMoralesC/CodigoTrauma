<?php

$curl = curl_init();
$api_key = 'd94d98d843f44bcf3ee01fad16d4650a-209d5a4f-3d57-4213-8059-a9f110a6286d';

curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://j33yy9.api.infobip.com/sms/2/text/advanced',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>'{"messages":[{"destinations":[{"to":"56950431011"},{"to":"56950949915"}],"from":"InfoSMS","text":"CODIGO TRAUMA:This is a sample message"}]}',
    CURLOPT_HTTPHEADER => array(
        'Authorization: App d94d98d843f44bcf3ee01fad16d4650a-209d5a4f-3d57-4213-8059-a9f110a6286d',
        'Content-Type: application/json',
    ),
));

$response = curl_exec($curl);

// Verificar errores en la solicitud cURL
if ($response === false) {
    echo 'Error cURL: ' . curl_error($curl);
} else {
    // Verificar el código de respuesta HTTP
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    if ($http_code != 200) {
        echo 'Error HTTP: ' . $http_code;
        echo $response;
    } else {
        // Si llegamos aquí, la solicitud fue exitosa
        echo $response;
    }
}

curl_close($curl);

?>