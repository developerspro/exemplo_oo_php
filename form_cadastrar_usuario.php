<?php
session_start();
include "cabecalho.php";
?>
<?php
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: index.php');
    exit;
}

include "menu.php"
?>
<form action="cadastrar.php" method="post" class="form-control">
<div class="row">
    <div class="col"></div>
    <div class="col">
        <label for="" class="form-label">Usuario</label>
        <input type="text" name="usuario" id="" class="form-control">
        <label for="" class="form-label">Senha</label>
        <input type="text" name="senha" id="" class="form-control">
        <input type="submit" value="Cadastrar" class="btn btn-success mt-3">
    </div>
    <div class="col">
     
    </div>
</div>

</form>
<?php include "rodape.php";?>