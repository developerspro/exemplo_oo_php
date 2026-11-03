<?php 


class Dao{ 

private $pdo;

public function __construct(){
    try{
    $dsn = "mysql:host=192.168.8.7;dbname=professor1";
    $username = "professor1";
    $password = "professor1";
    $this->pdo = new PDO($dsn, $username, $password);
    } 
    catch(PDOException $erro){
        echo $erro->getMessage();
    }
}

}