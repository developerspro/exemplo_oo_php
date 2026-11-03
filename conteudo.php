<form action="autenticar.php" method="post" class="form-control">
<div class="row">
    <div class="col"></div>
    <div class="col">
        <label for="" class="form-label">Usuario</label>
        <input type="text" name="usuario" id="" class="form-control">
        <label for="" class="form-label">Senha</label>
        <input type="text" name="senha" id="" class="form-control">
        <input type="submit" value="Enviar" class="btn btn-success mt-3">
    </div>
    <div class="col">
     
    </div>
</div>
<div class="container">
   <?php  if(isset($_GET["erro"]) and $_GET["erro"]==1): ?>
    <div class="row bg-danger">
        <div class="col">
               
        
           <?php  echo "Usuario ou senha invalida"; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

</form>
