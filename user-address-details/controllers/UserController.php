<?php

class UserController{
    private $user;
    function __construct($db){
        $this->user = new User($db);
    }

    public function index(){

      try{

        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 10;
        $data = $this->user->getUsers($page,$limit);
        
        if(empty($data)){

            $data = [
                "status" => false,
                "message" => USER_NOT_FOUND,
            ];

            $status_code = HTTP_NOT_FOUND;
            $status = false;
        }else{
            $status_code = HTTP_OK;
            $status = true;
        }

      }catch(Exception $e){

            Logger::log("Index Error: ". $e->getMessage());
            $status_code = HTTP_SERVER_ERROR;
            $data = [
                 "status" => false,
                 "message"=> INTERNAL_SERVER_ERROR
            ];
        }

        Response::json($data, $status_code);

    }

    public function store(){

      try{

        $data = json_decode(file_get_contents("php://input"), true);
        $errors = Validator::validate($data,
                                [
                                    'firstName' => ['required','no_space','no_special_chars','max:50'],
                                    'lastName' => ['required','no_space','no_special_chars','max:50'],
                                    'email' => ['required','email','no_space','no_special_chars','max:100']
                                ]);

        if(!empty($errors)){
            $response = $errors;
            $response['status'] = false;
            $status_code = HTTP_VALIDATION;

       }else{

            $status_code = HTTP_CREATED;
            $user = $this->user->create($data);

            $response = [
                "id" => $user['id'],
                "firstName" => $user['first_name'],
                "lastName" => $user['last_name'],
                "email" => $user['email'],
            ];
        }

      }catch(PDOException $e){

            $status_code = HTTP_SERVER_ERROR;
            Logger::log($e->getMessage());

            $response = [
                "status" => false,
                "message"=> DATABASE_SERVER_ERROR
            ];


        }catch(Exception $e){

            Logger::log($e->getMessage());
            $status_code = HTTP_SERVER_ERROR;
            $response = [
                 "status" => false,
                 "message"=> INTERNAL_SERVER_ERROR
            ];

        }

        Response::json($response, $status_code);
    }

    public function show($id){

        try{

            $user = $this->user->getUserWithAddress($id);
            if(!$user){

                $status_code = HTTP_NOT_FOUND;
                $user = [
                    "status" => false,
                    "message"=>  USER_ADDRESS_NOT_FOUND
                ];

            }else{
                $status_code = HTTP_OK;
            }

        } catch(Exception $e){

            Logger::log($e->getMessage());

            $status_code = HTTP_SERVER_ERROR;
            $user = [
                 "status" => false,
                 "message"=> INTERNAL_SERVER_ERROR
            ];
        }

        Response::json($user, $status_code);
    }

    public function update($id){

        try{

        $data = json_decode(file_get_contents('php://input'),true);
        $errors = Validator::validate($data,
                            [
                                'firstName'=>['required','no_space','no_special_chars','max:50'],
                                'lastName'=>['required','no_space','no_special_chars','max:50']
                            ]);

        if(!empty($errors)){

            $response = $errors;
            $response['status'] = false; 
            $status_code = HTTP_VALIDATION;

        }else{

            $result = $this->user->update($id, $data);


            if(!$result)
            {
                $response = [
                    "status" => false,
                    "message" => USER_NOT_FOUND
                ];

                $status_code = HTTP_NOT_FOUND;

            }else{

                $response = [
                    "id" => $result['id'],
                    "first_name" => $result['first_name'],
                    "last_name" => $result['last_name'],
                    "email" => $result['email']
                ];

                $status_code = HTTP_OK;
            } 
        }

        }catch(Exception $e){

            Logger::log($e->getMessage());

            $status_code = HTTP_SERVER_ERROR;
            $response = [
                 "status" => false,
                 "message"=> UPDATION_FAILED
            ];

        }

        Response::json($response,$status_code);
    }

    public function delete($id){

        try{

            $user = $this->user->getById($id);
            if(!$user){
                $response = [
                    "status" => false,
                    "message" => USER_NOT_FOUND,
                ];

                $status_code = HTTP_NOT_FOUND;

            }else{
                $response = [
                    "status" => true,
                    "message" => DELETED
                ];

                $status_code = HTTP_OK;
                $this->user->delete($id);
            }
       

        }catch(Exception $e){

            Logger::log($e->getMessage());

            $status_code = HTTP_SERVER_ERROR;
            $response = [
                 "status" => false,
                 "message"=> DELETION_FAILED
            ];
        }

        Response::json($response,$status_code);
    }
}