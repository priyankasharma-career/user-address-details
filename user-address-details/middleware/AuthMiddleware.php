<?php

class AuthMiddleware{

    public static function handle(){
        $headers = getallheaders();
        $requestApiKey = $headers['x-api-key'] ?? '';
        $envApiKey = $_ENV['API_KEY'] ?? '';
        if($requestApiKey != $envApiKey){

            Logger::log("API Key missing in the header or mismatched");
            Response::json(["message" => "Unauthorized"], HTTP_UNAUTHORIZED);
        }
    }
}