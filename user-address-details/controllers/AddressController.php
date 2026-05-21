<?php

class AddressController{
    private $address;
    private $user;
    function __construct($db){
        $this->address = new Address($db);
        $this->user = new User($db);
    }

    public function index(){
        try{

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;
            $userId = $_GET['user_id'] ?? null;

            $data = $this->address->getAddresses($userId, $page, $limit);

            if(empty($data)){

                $data = [
                    "status" => false,
                    "message" => "No addresses found",
                ];

                $status_code = HTTP_NOT_FOUND;
                $status = false;

            }else{
                $status_code = HTTP_OK;
                $status = true;
            }

        }catch(Exception $e){

        Logger::log($e->getMessage());

        $status_code = HTTP_SERVER_ERROR;
        $data = [
                "status" => false,
                "message"=> INTERNAL_SERVER_ERROR
        ];
    }

    Response::json($data, $status_code);
}

    public function store($id){
        try{
            $data = json_decode(file_get_contents("php://input"), true);

            $errors = Validator::validate($data,
                                    [
                                        'addressLine1'=>['required','no_special_chars','max:200'],
                                        'addressLine2'=>['required','no_special_chars','max:200'],
                                        'city'=>['required','alpha','no_special_chars','max:50'],
                                        'county'=>['required','alpha','no_special_chars','max:50'],
                                        'postcode'=>['required','no_space','no_special_chars','max:10'],
                                        'country'=>['required','alpha','no_special_chars','max:50']
                                    ]);

            if(!empty($errors)){
                $response = $errors;
                $status_code = HTTP_VALIDATION;

            }else{

                // check user exists first
                $user = $this->user->getById($id);
                if(!$user){
                    Response::json(["user_id" => USER_ID_NOT_FOUND], HTTP_VALIDATION);
                }

                $result = $this->address->create($id, $data);
                $status_code = HTTP_CREATED;

                $response = [
                    "id" => $result['id'],
                    "addressLine1" => $result['address_line_1'],
                    "addressLine2" => $result['address_line_2'],
                    "city" => $result['city'],
                    "county" => $result['county'],
                    "postcode" => $result['postcode'],
                    "country" => $result['country']
                ];
            }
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

    public function update($userId, $addressId){

        try{
            $data = json_decode(file_get_contents('php://input'), true); 
            $errors= Validator::validate($data,
                                 [
                                    'addressLine1'=>['required','no_special_chars','max:200'],
                                    'addressLine2'=>['required','no_special_chars','max:200'],
                                    'city'=>['required','alpha','no_special_chars','max:50'],
                                    'county'=>['required','alpha','no_special_chars','max:50'],
                                    'postcode'=>['required','no_space','no_special_chars','max:10'],
                                    'country'=>['required','alpha','no_special_chars','max:50']
                                ]);

                if(!empty($errors)){

                    $response = $errors;
                    $response['status'] = false; 
                    $status_code = HTTP_VALIDATION;

                }else{

                    $result = $this->address->update($userId, $addressId, $data);

                    if(!$result){

                        Logger::log("Address not found for the given address id");

                        $status_code = HTTP_NOT_FOUND;
                        $response = [
                            "status" => false,
                            "message"=> UPDATION_FAILED
                        ];

                    }else{
                    
                        $response = [
                            "status" => true,
                            "id" => $result['id'],
                            "addressLine1" => $result['address_line_1'],
                            "addressLine2" => $result['address_line_2'],
                            "city" => $result['city'],
                            "county" => $result['county'],
                            "postcode" => $result['postcode'],
                            "country" => $result['country']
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
    
}