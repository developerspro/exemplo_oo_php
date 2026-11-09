<?php
session_start();

require_once "Dao.php";
$dao = new Dao();
$dao->removerUsuario($_GET["id"]);


include "cabecalho.php";
include "menu.php";

echo "removido com sucesso";

include "rodape.php";