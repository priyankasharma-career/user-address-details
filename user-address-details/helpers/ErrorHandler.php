<?php

set_exception_handler(function($e){
    $data = [
        "status" => false,
        "message" => $e->getMessage()
    ];
    Response::json($data, HTTP_SERVER_ERROR);
});