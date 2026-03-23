<?php
if(!function_exists("trans")) {
    function trans($key = null , $default = null ) : string  {
         $trans = explode("." , $key);
         $lang = session_has("locale") ? session("locale" ) :
         (
            empty(($default ?? config("lang.default"))) 
            ? 
            config("lang.fallback")
            : (
                $default ?? config("lang.default")
            )
         );
        if(count($trans) >= 2) {
            $arr = config("lang.path") . '/' . $lang . "/" . $trans[0] . ".php";
            if(!file_exists($arr)) {
                return '';
            }
            return isset((include $arr) [
                $trans[1]
            ]) ? (include $arr) [
                $trans[1]
            ] : "*****";
        }
        return '';
    }
}

if(!function_exists("set_trans")) {
    function set_trans($key)  {
         session("locale" , $key);
    }
}

if(!function_exists("get_lange")) {
    function get_lange()  {
        if(session("locale") && session("locale")!= "")
            return session("locale");
        return "ar";
    }
}

