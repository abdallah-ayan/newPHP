<?php 
    if(!function_exists("request")) {
        function request($key) {
            if(isset($_FILES[$key]))
                return $_FILES[$key];
            return isset($_REQUEST[$key]) ? $_REQUEST[$key] : null; 
        }
    } 
?>