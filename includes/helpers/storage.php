<?php

if(!function_exists("storage")) {
    function storage($path) {
        if(file_exists($path)){
            header("Content-Description: file from server");
            header("Content-Type: attachment; filename=".basename($path));
            header("Content-Disposition: attachment; filename=".basename($path));
            header("Cache-Control: must-revalidate");
            header("Expiers: 0");
            header("Pragma: public");
            header("Content-Length:".filesize($path));
            readfile($path);
            exit;
        }
    }
}



if(!function_exists("store_file")) {
    function store_file($from , $to , $fileName) {
        if(!isset($from["tmp_name"])) {
            return false;
        };
        $path = config("files.files_path") . "/" . ltrim($to . "/");
        if(!is_dir($path))
             mkdir($path, 0777, true); 
        move_uploaded_file($from["tmp_name"] , rtrim($path , "/") . "/" . $fileName);   
        return true;
    }
}

if(!function_exists("delete_file")) {
    function delete_file($path) {
        if(file_exists($path))
            return unlink($path);
        return false;
    }
}

if(!function_exists("remove_folder")) {
    function remove_folder($path) {
        if(is_dir($path))
            return rmdir($path);
        return false;
    }
}
