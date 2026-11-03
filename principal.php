<?php
session_start();
include "cabecalho.php";
?>
<?php
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: index.php?erro=1');
    exit;
}

include "menu.php"
?>
//conteudo
<?php
include "rodape.php";
?>