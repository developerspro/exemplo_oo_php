<?php
session_start();
require_once "conexao.php";

$usuario = $_POST["usuario"];
$senha = $_POST["senha"];

$stmt = $pdo->prepare("INSERT INTO login (usuario, senha) VALUES (:usuario, :senha)");
$stmt->bindParam(':usuario', $usuario);
$stmt->bindParam(':senha', $senha);
$stmt->execute();

include "cabecalho.php";
include "menu.php";
echo "usuario cadastrado com sucesso:".$usuario;
include "rodape.php";
