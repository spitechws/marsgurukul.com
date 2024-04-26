<?php
if ((int)phpversion() > 7) {
    echo "<h1>Current PHP Version is : " . phpversion() . " , but this project requires php version 7.x</h1>";
    exit;
}

function getBaseUrl()
{
    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
    $protocol = $isHttps ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = $protocol . $host;
    if (isset($_SERVER['SERVER_PORT']) && (!$isHttps && $_SERVER['SERVER_PORT'] != 80) || ($isHttps && $_SERVER['SERVER_PORT'] != 443)) {
        $baseUrl .= ':' . $_SERVER['SERVER_PORT'];
    }
    $baseUrl .= str_replace(basename($_SERVER['SCRIPT_NAME']), "", $_SERVER['SCRIPT_NAME']);
    return $baseUrl;
}
