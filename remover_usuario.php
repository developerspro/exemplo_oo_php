<?php
session_start();

require_once "conexao.php";

$id= $_GET["id"];
$stmt = $pdo->prepare("DELETE FROM login WHERE id = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();

include "cabecalho.php";
include "menu.php";

echo "removido com sucesso";

include "rodape.php";