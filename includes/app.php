<?php 

require __DIR__."/helpers/helper.php";
// $connect = mysqli_connect(
//     config("db.servername") ,
//     config("db.username") ,
//     config("db.password") ,
//     config("db.dbname") ,
//     config("db.port")
// );

// $global_query;

// if(!$connect) {
//     die("error in connection ");
// }


$helpers = [ "AES" ,"session" , "db" , 'mail' , "routing" , "translation" , "request" , "storage", "validation" , "view" ];

foreach($helpers as $helper) {
    require __DIR__."/helpers/" . $helper . ".php";
}

session_save_path(
    config("session.session_save_path")
);
ini_set("session.gc_probability" , 1);
session_start([
    "cookie_lifetime" => config("session.timeout")
]);
require_once base_path("/")."/routes/web.php";
require_once base_path("/")."/includes/exception_error.php";
route_init();




// mysqli_close($connect);