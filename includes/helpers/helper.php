<?php
if(!function_exists("config")) {
    function config(string $key) {
        $config = explode("." , $key);
        if(count($config) == 2) {
            $arr = include base_path("config/" . $config[0]  . '.php');
            return $arr [
                $config[1]
            ];
        }
    }
}

if(!function_exists("base_path")) {
    function base_path($path) {
        return getcwd() .'/../' . ltrim($path , "/");
    }
}
