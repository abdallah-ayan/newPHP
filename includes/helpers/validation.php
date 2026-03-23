<?php


if(!function_exists("validation")) {
    function validation($attributes, $translations = null , $http_header = "redirect"){
        $validations = [];
        $values = [];
        foreach($attributes as $attr => $rules) {
            $value = request($attr);
            $attribute_validate = [];
            $values[$attr] = $value;
            $translate = $translations[$attr];
            
            foreach(explode("|" , $rules) as $rule){
                if($rule == "email" && !filter_var($value , FILTER_VALIDATE_EMAIL)) {
                    $attribute_validate[] =  str_replace(":attribute" , $translate  ?? $attr , trans("validation.email"));
                } elseif($rule == "required" && (is_null($value) | empty($value))) {
                    $attribute_validate[] =  str_replace(":attribute" , $translate  ?? $attr , trans("validation.required"));
                } elseif($rule == "integer" && !filter_var($value , FILTER_VALIDATE_INT)) {
                    $attribute_validate[] = str_replace(":attribute" , $translate ?? $attr , trans("validation.int") );
                } elseif($rule == "string" && !preg_match('/^[\p{L} ]+$/u', $value)) {
                    $attribute_validate[] = str_replace(":attribute" , $translate ?? $attr , trans("validation.string") );
                }elseif ($rule == "numereic" && !is_numeric($value)) {
                    $attribute_validate[] = str_replace(":attribute" , $translate ?? $attr , trans("validation.numereic") );
                }
                if(!empty($attribute_validate) && is_array($attribute_validate)) {
                    $validations[$attr] = $attribute_validate; 
                }
            }
        }

        if(count($validations) > 0){
            if($http_header == "redirect") {
                session("old_values" , json_encode($values , JSON_UNESCAPED_UNICODE));
                session("validations" , json_encode($validations , JSON_UNESCAPED_UNICODE));    
                redirect("/");      
            }
            elseif ($http_header == "api") {
                return json_encode($validations , JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);
            } 
        }else {
            return $values;
        }
    }
}


if(!function_exists("any_errors")) {
    function any_errors($offset = null){
        $arr = json_decode( session("validations") , true) ;
        if(!is_null($offset)) {
            if(isset($arr[$offset])){
                $text = $arr[$offset];
                unset($arr[$offset]);
                session_flush("validations");
                session("validations" , json_encode($arr , JSON_UNESCAPED_UNICODE));
                return $text;
            }
            return null;
        }
        return $arr;
    }
}



if(!function_exists("get_error")) {
    function get_error($offset){
        $error = "<div class='m-3'>";
        foreach((any_errors($offset) ?? []) as $err){
            $error.= "<p>". $err . "</p>";
        }
        $error.= "</div>";
        return $error;
    }
}

if(!function_exists("get_old_values"))  {
    function get_old_values($offset) {
        $arr = json_decode(session("old_values") , true);
        return is_array($arr) && isset($arr[$offset]) ? $arr[$offset] : "";
    }
}