<?php
require_once "conexao.php";

$sql = "select * from login where usuario='".$_POST["usuario"]."' and senha='".$_POST["senha"]."'";
$stmt = $pdo->query($sql);
$linha = $stmt->fetch();
if($linha){
    session_start();
    $_SESSION['logado']=true;
    $_SESSION['usuario']= $_POST["usuario"];
 header("Location:principal.php");
} else { 
 header("Location:index.php?erro=1");

}

