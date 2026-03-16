<?php
function sanitize($data){
    return htmlspecialchars(strip_tags(trim($data)));
}

function encryptData($data){
    $key = "1234567891234567";
    return openssl_encrypt($data,"AES-128-ECB",$key);
}

function decryptData($data){
    $key = "1234567891234567";
    return openssl_decrypt($data,"AES-128-ECB",$key);
}

function validPassword($pass){
    return preg_match('/^[a-zA-Z0-9]{8,}$/',$pass);
}
?>