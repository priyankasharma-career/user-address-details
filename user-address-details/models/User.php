<?php

class User{
    private $conn;
    function __construct($db){
        $this->conn = $db;
    }

    public function create($data){
        try{
            $query = "INSERT INTO users(first_name,last_name,email)VALUES(:first_name, :last_name, :email) RETURNING *";

            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                    ':first_name'=>$data['firstName'], 
                    ':last_name'=>$data['lastName'], 
                    ':email'=>$data['email']
                ]);

            return $stmt->fetch(PDO::FETCH_ASSOC);

        }catch(PDOException $e){

            if($e->getCode()=="23505"){
                Response::json(["message" => EMAIL_EXISTS], HTTP_CONFLICT);
            }
            
            Response::json(["message" => $e->getMessage()], HTTP_SERVER_ERROR);
        }
    }

    public function getById($id){
        $query = "SELECT * FROM users WHERE id=:id";
        $stmt = $this->conn->prepare($query);$stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserWithAddress($id){
        $sql = "SELECT u.id, u.first_name, u.last_name, u.email, a.id as address_id, a.address_line_1, a.address_line_2,
                a.city, a.county, a.postcode, a.country FROM users u LEFT JOIN addresses a ON u.id=a.user_id WHERE u.id=:id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id'=>$id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if(empty($rows)){
            return null;
        }

        $user = [
            "id"=>$rows[0]['id'],
            "firstName"=>$rows[0]['first_name'],
            "lastName"=>$rows[0]['last_name'],
            "email"=>$rows[0]['email'],
            "addresses"=>[]
        ];

        foreach($rows as $row){
            if($row['address_id']){

                $user['addresses'][] = [
                    "id"=>$row['address_id'],
                    "addressLine1"=>$row['address_line_1'],
                    "addressLine2"=>$row['address_line_2'],
                    "city"=>$row['city'],
                    "county"=>$row['county'],
                    "postcode"=>$row['postcode'],
                    "country"=>$row['country']
                ];
            }
        }

        return $user;
    }

    public function getUsers($page, $limit){

        print_r($page, $limit);

        $offset = ($page-1) * $limit;
        $query = "SELECT * FROM users LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit',$limit,PDO::PARAM_INT);
        $stmt->bindValue(':offset',$offset,PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    public function update($id, $data){

        $sql = "UPDATE users SET first_name=:first,last_name=:last WHERE id=:id RETURNING *";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':first'=>$data['firstName'],':last'=>$data['lastName'],':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($id){

        $sql = "DELETE FROM users WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id'=>$id]);

    }

    public function createUserWithAddress($user, $address){
        try{
            $this->conn->beginTransaction();
            $this->conn->commit();
        }catch(Exception $e){
            $this->conn->rollBack();
            throw $e;
        }
    }

}