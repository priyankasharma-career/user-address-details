<?php

class Validator
{
    public static function validate($data,$rules)
    {
        $errors=[];
        foreach($rules as $field=>$ruleList){
            foreach($ruleList as $rule)
            {
                if($rule == "required" && (!isset($data[$field]) || trim($data[$field])=="")){
                    $errors[$field] = ucfirst($field)." is required";
                    break;
                }

                if($rule == "email" && isset($data[$field])){
                    $email = trim($data[$field]);
                    $pattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
                    if(!preg_match($pattern, $email)){
                        $errors[$field] = "Please enter valid email address";
                    }
                }

                if(strpos($rule,"max:") === 0){
                    $max = explode(":",$rule)[1];
                    if(strlen($data[$field]) > $max){
                        $errors[$field] = ucfirst($field). " max ".$max. " characters allowed";
                    }
                }

                if($rule == "numeric" && isset($data[$field]) && !ctype_digit( $data[$field])){
                    $errors[$field] = ucfirst($field). " only digits allowed";
                }

                if(strpos($rule,"digits:") === 0){
                    $digit = explode(":",$rule)[1];
                    if(strlen($data[$field]) != $digit){
                        $errors[$field] = ucfirst($field)." must be ".$digit." digits";
                    }
                }

                if($rule == "alpha" && isset($data[$field]) && !preg_match("/^[a-zA-Z ]+$/",$data[$field])){
                    $errors[$field] = ucfirst($field)." only letters allowed";
                }

                if($rule == "no_space" && isset($data[$field]) && preg_match('/\s/', $data[$field])){
                    $errors[$field] = ucfirst($field)." spaces are not allowed";
                }

                //if(strpos($rule,'regex:') === 0){
                //    $pattern = substr($rule,6);
                //    if(isset($data[$field]) && !preg_match($pattern, $data[$field])){
                //        $errors[$field] = ucfirst($field)." format invalid";
                //    }
                //}

                if($rule == "no_special_chars" && isset($data[$field]) && preg_match('/[#$%^&*()_+\=\[\]{};:"\\\\|<>\/?~`!-]/', $data[$field])){
                    $errors[$field] = ucfirst($field)." special characters are not allowed";
                }

            }
        }

        return $errors;
    }
}