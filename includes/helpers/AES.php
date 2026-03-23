<?php

if(!function_exists("encrypt")) {
    function encrypt($value) {
        $cipher = config("session.encryption_mode");
        $inlen = openssl_cipher_iv_length($cipher );
        $iv = openssl_random_pseudo_bytes($inlen);
        $key = config("session.encryption_key");
        $ciphertext_raw = openssl_encrypt($value , $cipher , $key , OPENSSL_RAW_DATA , $iv);
        $hmac = hash_hmac('sha256' , $ciphertext_raw , $key , true);
        $cipher_text = base64_encode($iv.$hmac.$ciphertext_raw);
        return $cipher_text;
    }
}


if(!function_exists("decrypt")) {
    function decrypt($ciphertext) {
        $cipher = config("session.encryption_mode");
        $key = config("session.encryption_key");
        $convert = base64_decode($ciphertext );
        $inlen = openssl_cipher_iv_length($cipher );
        $iv = substr($convert , 0 , $inlen);
        $hmac = substr($convert , $inlen , 32);
        $ciphertext_raw = substr($convert , $inlen + 32 );
        $text = openssl_decrypt($ciphertext_raw , $cipher , $key , OPENSSL_RAW_DATA , $iv );
        // check
        $calcmack = hash_hmac('sha256' , $ciphertext_raw , $key , true);
        if(hash_equals($hmac , $calcmack)) {
            return $text;
        }
        return null;
    }
}
