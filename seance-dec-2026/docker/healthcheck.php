<?php

$contexte = stream_context_create([
    'http' => [
        'timeout' => 3,
        'ignore_errors' => true,
    ],
]);
$url = getenv('HEALTHCHECK_URL') ?: 'http://127.0.0.1:8080/';
$reponse = @file_get_contents($url, false, $contexte);
$entete = $http_response_header[0] ?? '';

if ($reponse === false || !preg_match('/^HTTP\/\S+ 2\d\d\b/', $entete)) {
    exit(1);
}
