<?php

$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if($request == "/api/users" && $method == "POST"){
    $userController->store();
}

if(preg_match('/\/api\/users\/(\d+)\/addresses/', $request, $matches) && $method == "POST"){
    $addressController->store($matches[1]);
}

if(preg_match('/\/api\/users\/(\d+)$/',$request,$matches) && $method=="GET"){
    $userController->show($matches[1]);
}

if($request == "/api/users-list" && $method == "GET"){
    $userController->index();
}

if(preg_match('/\/api\/users-update\/(\d+)/', $request, $matches) && $method=="PUT"){
    $userController->update($matches[1]);
}

if(preg_match('/\/api\/users-delete\/(\d+)/',$request,$matches) && $method == "DELETE" ){
    $userController->delete($matches[1]);
}

if(preg_match('/\/api\/users\/(\d+)\/addresses-update\/(\d+)/', $request,$matches) && $method == "PUT"){
    $addressController->update($matches[1],$matches[2]);
}

if($request=="/api/addresses-list" && $method=="GET"){
    $addressController->index();
}