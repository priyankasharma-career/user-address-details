<?php

class Database{
    private $host;
    private $db;
    private $user;
    private $pass;
    private $port;
    public function __construct(){
        $this->host=$_ENV['DB_HOST'];
        $this->db=$_ENV['DB_NAME'];
        $this->user=$_ENV['DB_USER'];
        $this->pass=$_ENV['DB_PASS'];
        $this->port=$_ENV['DB_PORT'];
    }

    public function connect(){
        try{

            $pdo=new PDO("pgsql:
                host={$this->host};
                port={$this->port};
                dbname={$this->db}",
                $this->user,
                $this->pass
            );

            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $pdo;
        }catch(PDOException $e){
            die("Connection failed: ".$e->getMessage());
        }
    }
}