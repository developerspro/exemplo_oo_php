<?php
require_once "Dao.php";

$dao = new Dao();
$linha = $dao->autenticar($_POST["usuario"],$_POST["senha"]);

if($linha){
    session_start();
    $_SESSION['logado']=true;
    $_SESSION['usuario']= $_POST["usuario"];
 header("Location:principal.php");
} else { 
 header("Location:index.php?erro=1");

}

