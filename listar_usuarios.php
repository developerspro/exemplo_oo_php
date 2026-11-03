<?php
session_start();
require_once "conexao.php";

$stmt = $pdo->prepare("SELECT * FROM login");
$stmt->execute();
$usuario = $stmt->fetchAll();

include "cabecalho.php";
include "menu.php";
?>
<div class="container">
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">usuario</th>
      <th scope="col">senha</th>
      <th scope="col">Açoes</th>
    </tr>
  </thead>
  <tbody>
<?php
foreach($usuario as $linha){
  ?>
    <tr>
      <th scope="row"><?php echo $linha["id"];?></th>
      <td><?php echo $linha["usuario"];?></td>
      <td><?php echo $linha["senha"];?></td>
      <td><a href="remover_usuario.php?id=<?php echo $linha["id"]?>" onclick="return confirm('Remover usuario?');"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash2-fill" viewBox="0 0 16 16">
  <path d="M2.037 3.225A.7.7 0 0 1 2 3c0-1.105 2.686-2 6-2s6 .895 6 2a.7.7 0 0 1-.037.225l-1.684 10.104A2 2 0 0 1 10.305 15H5.694a2 2 0 0 1-1.973-1.671zm9.89-.69C10.966 2.214 9.578 2 8 2c-1.58 0-2.968.215-3.926.534-.477.16-.795.327-.975.466.18.14.498.307.975.466C5.032 3.786 6.42 4 8 4s2.967-.215 3.926-.534c.477-.16.795-.327.975-.466-.18-.14-.498-.307-.975-.466z"/>
</svg></a></td>
    </tr>
    <?php
    }
     ?>
  </tbody>
</table>
</div>
<?php
include "rodape.php";
?>