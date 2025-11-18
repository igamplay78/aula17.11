<?php
include "conexao.php";
session_start();
if(!isset($_SESSION['email'])){
    header("location: login_usuario.php");
    exit;
}
include "menu.php";
?>
<div class="container">
    <h2>Cadastro de Novo Produto</h2>
    <form action="salva_produto.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Nome:</label>
            <input type="text" name="nome" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descrição:</label>
            <textarea name="descricao" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Data de Validade:</label>
            <input type="date" name="data_validade" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Quantidade em Estoque:</label>
            <input type="number" name="qt_estoque" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Estoque Mínimo:</label>
            <input type="number" name="qt_minima" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Último Preço:</label>
            <input type="text" name="ultimo_preco" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Salvar Produto</button>
    </form>
</div>