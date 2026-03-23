<?php

if(!function_exists("view")) {

    
    function view(string $path , $arr = []) { 
        $file = config("view.path") . "/" . str_replace("." , "/" , $path) . ".php";
        if(file_exists($file)) {
            foreach($arr as $key => $val) {
                $$key = $val;
            }
            $view = $file;
        }else {
            $view = include config("view.path") . '/404.php';
        }
        view_engine($view);
    }
}
if(!function_exists("view_engine")) {
    function view_engine(string $view) {
        $file_path = explode("/" , str_replace("\\" , "/" , $view));
        if(!file_exists(base_path("storage/views/" . end($file_path)))) {
            $file = file_get_contents($view);
            
            $file = str_replace("{{", "<?= ", $file);
            $file = str_replace("}}", "?>", $file);
            // if
            $file = preg_replace("/@if\((.*?)\)/i" , "<?php if($1): ?>" , $file);
            $file = str_replace("@endif", "<?php endif; ?>", $file);
            // foreach
            $file = preg_replace("/@foreach\((.*?)\)/i" , "<?php foreach($1): ?>" , $file);
            $file = str_replace("@endforeach", "<?php endforeach; ?>", $file);
    
            file_put_contents(base_path("storage/views/" . end($file_path)) , $file);
        } 
        include base_path("storage/views/" . end($file_path));
    }
}