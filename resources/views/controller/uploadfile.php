<?php
// store_file(request("image") , 'images' , request("image")["name"]);
// header("Location: /public");
// exit;


print_r(validation(
    [
        "email" => "email|required" ,
        "mobile" => "integer|required",
        "address"=>"string|required"
    ] , 
    [
        "email" => trans("main.email") ,
        "mobile" => trans("main.mobile"),
        "address"=>trans("main.address"),
    ] 
));

session_flush("old_values");


