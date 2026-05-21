<?php

class Response{

    public static function json($data, $status = HTTP_OK){
        http_response_code($status);
        header("Content-Type: application/json");
        echo json_encode($data);
        exit;
    }
}