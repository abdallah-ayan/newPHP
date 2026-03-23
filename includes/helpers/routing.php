<?php

$routes = [];
if(!function_exists("route_get")){
    function route_get($seqment , $view = null) {
        global $routes;
        $routes["GET"][] = [
            'view' => $view ,
            'seqment' => "/public/" . ltrim($seqment , "/")
        ];
    }
}

if(!function_exists("route_post")){
    function route_post($seqment , $view = null) {
        global $routes;
        $routes["POST"][] = [
            'view' => $view ,
            'seqment' => "/public/" . ltrim($seqment , "/")
        ];
    }
}

if(!function_exists("route_init")){
    function route_init() {
        global $routes;
        $GET_ROUTES = $routes["GET"] ?? [];
        $POST_ROUTES = $routes["POST"] ?? [];
        $seqment_url = seqment();
        if(!isset($_POST["_method"])) {
            foreach($GET_ROUTES as $rget) {
                if($seqment_url == $rget["seqment"]) {
                    view($rget["view"]);
                }
            }
        }

        if(isset($_POST) && isset($_POST["_method"]) && count($_POST) > 0) {
             foreach($POST_ROUTES as $rpost) {
                if($seqment_url == $rpost["seqment"]) {
                    view($rpost["view"]);
                }
            }
             if(!is_null(seqment()) && !in_array(seqment() , array_column($POST_ROUTES , 'seqment')) && isset($_POST["_method"])) {
                echo '<h1>404 not found e</h1>';
                exit(); 
            }
        }
    }
}


if(!function_exists("seqment")){
    function seqment() {
        // if route / only
        if( $_SERVER["REQUEST_URI"] == "/php/" || $_SERVER["REQUEST_URI"] == "/" ) {
            return "/";
        }
        return (explode("?" , ltrim(str_replace("/php", "", $_SERVER["REQUEST_URI"]) , "/") )[0] == "?") ?
         "/" :
        "/" . explode("?" , ltrim(str_replace("/php", "", $_SERVER["REQUEST_URI"]) , "/") )[0]  ;
    }
}


if(!function_exists("url")){
    function url($segment) {
        $url = (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on") ? "https://" : "http://" ;
        $url .= $_SERVER["HTTP_HOST"];
        return $url . '/public/'. ltrim($segment , '/' );
    }
}


if(!function_exists("redirect")){
    function redirect($path) {
        header("Location: " . url($path));
        exit();
    }
}
