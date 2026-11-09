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
    catch(Exception $erro){
        echo $erro->getMessage();
    echo "<br>erro ao acessar<br>entre em contato com o administrador<br>tel:119999-999";
    exit;
    }
}

public function autenticar($user,$pass){
    $sql = "select * from login where usuario='".$user."' and senha='".$pass."'";
    $stmt = $this->pdo->query($sql);
    $linha = $stmt->fetch();
    return $linha;
}

public function listarUsuarios(){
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