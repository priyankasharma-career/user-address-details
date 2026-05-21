<?php

class Address{
    private $conn;
    
    function __construct($db){
        $this->conn=$db;
    }

    public function create($user_id,$data){

        $sql = "INSERT INTO addresses(user_id, address_line_1, address_line_2, city, county, postcode, country) 
                VALUES(:user_id, :line1, :line2, :city, :county, :postcode, :country) RETURNING *";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute(
            [
                ':user_id'=>$user_id, 
                ':line1'=>$data['addressLine1'], 
                ':line2'=>$data['addressLine2'], 
                ':city'=>$data['city'], 
                ':county'=>$data['county'], 
                ':postcode'=>$data['postcode'], 
                ':country'=>$data['country']
            ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($userId, $addressId, $data){

        $sql = "UPDATE addresses SET address_line_1=:address1,address_line_2=:address2,city=:city,county=:county,postcode=:postcode,country=:country 
                WHERE id=:addressId AND user_id=:userId RETURNING *";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':address1'=>$data['addressLine1'],
            ':address2'=>$data['addressLine2'] ?? null,
            ':city'=>$data['city'],
            ':county'=>$data['county'],
            ':postcode'=>$data['postcode'],
            ':country'=>$data['country'],
            ':addressId'=>$addressId,
            ':userId'=>$userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   public function getAddresses($userId,$page,$limit){
        $offset = ($page-1) * $limit;

        $sql = "SELECT a.*, u.first_name, u.last_name FROM addresses a LEFT JOIN users u ON a.user_id=u.id";
        $params=[];
        if(!empty($userId)){
            $sql.=" WHERE a.user_id=:userId";
            $params[':userId']=$userId;
        }

        $sql.=" LIMIT :limit
            OFFSET :offset";

        $stmt=$this->conn->prepare($sql);

        if(!empty($userId)){
            $stmt->bindValue(':userId',$userId,PDO::PARAM_INT);
        }

        $stmt->bindValue(':limit',(int)$limit,PDO::PARAM_INT);
        $stmt->bindValue(':offset',(int)$offset,PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}