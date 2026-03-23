<?php

if(!function_exists("session")) {
    function session(string $key , mixed $value = null) : mixed {
        if(!is_null($value)) {
            $_SESSION[$key] = encrypt($value);
        }
        return isset($_SESSION[$key]) ? decrypt($_SESSION[$key]) : '';
    }
}

if(!function_exists("session_forget")) {
    function session_forget(string $key)  {
        unset($_SESSION[$key]);
    }
}


if(!function_exists("session_flush")) {
    function session_flush($key)  {

        if(!isset($_SESSION[$key])) {
            return null;   
        }

        $value = decrypt($_SESSION[$key]);

        unset($_SESSION[$key]);

        return $value;
    }
}

if(!function_exists("session_flush_all")) {
    function session_flush_all()  {
        session_destroy();
    }
}

if(!function_exists("session_has")) {
    function session_has($key)  {
        return isset($_SESSION[$key]);
    }
}