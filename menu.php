<?php 
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="ola.php">Controle de Estoque</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php
        if(!isset($_SESSION['email'])) {
        ?>
        <li class="nav-item">
          <a class="nav-link" href="cadastro_usuario.php">Cadastro</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login_usuario.php">Login</a>
        </li>
        <?php 
          }else{
        ?>
        <li class="nav-item">
          <a class="nav-link" href="ola.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="visualizar_estoque.php">Visualizar Estoque</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cadastro_produto.php">Novo Produto</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="registro_movimentacoes.php">Movimentações</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="sair.php">Sair</a>
        </li>
      </ul>
      <?php
          }
        if(isset($_SESSION['email'])) {
            echo "Usuário: ".$_SESSION['email'];
        }
      ?>
    </div>
  </div>
</nav>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>