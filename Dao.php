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

public function autenticar($usuario, $senha){

$sql = "select * from login where usuario='".$usuario."' and senha='".$senha."'";
$stmt = $this->pdo->query($sql);
$linha = $stmt->fetch();

return $linha;
}

public function listar(){
    $stmt = $this->pdo->prepare("SELECT * FROM login");
    $stmt->execute();
    $usuario = $stmt->fetchAll();
    return $usuario;
}


public function removerUsuario($id){
    
$stmt = $this->pdo->prepare("DELETE FROM login WHERE id = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();
}

}