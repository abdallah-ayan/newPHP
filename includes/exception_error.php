<?php

$GET_ROUTES = $routes["GET"] ?? [];
$POST_ROUTES = $routes["POST"] ?? [];

$getS = array_column($GET_ROUTES , "seqment");
if(!is_null(seqment()) && !in_array(seqment() , $getS) && !isset($_POST["_method"])) {
    if(
        preg_match("/^(storage|\/storage)/i" , 
            str_replace("/public" , "" , seqment())
        )
    ){
        storage(
            base_path(seqment())
        );
    }else {
        view("layout/404");
        exit();
    }
}

