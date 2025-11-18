<?php
include "conexao.php";
session_start();
if(!isset($_SESSION['email']) || !isset($_GET['id'])){
    header("location: login_usuario.php");
    exit;
}
include "menu.php";

$id_produto = $_GET['id'];
$sql = "SELECT * FROM tb_produto WHERE id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_produto);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$produto = mysqli_fetch_assoc($resultado);

if(!$produto) {
    echo "Produto não encontrado.";
    exit;
}
mysqli_stmt_close($stmt);
mysqli_close($con);
?>
<div class="container">
    <h2>Alterar Produto: <?php echo htmlspecialchars($produto['nome']); ?></h2>
    <form action="salva_alteracao.php" method="POST">
        <input type="hidden" name="id_produto" value="<?php echo $produto['id']; ?>">
        
        <div class="mb-3">
            <label class="form-label">Nova Quantidade em Estoque:</label>
            <input type="number" name="qt_estoque" class="form-control" value="<?php echo $produto['qt_estoque']; ?>" required>
            <small>Valor anterior: <?php echo $produto['qt_estoque']; ?></small>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Alterar Preço:</label>
            <input type="text" name="ultimo_preco" class="form-control" value="<?php echo $produto['ultimo_preco']; ?>">
             <small>Valor anterior: <?php echo $produto['ultimo_preco']; ?></small>
        </div>

        <div class="mb-3">
            <label class="form-label">Alterar Data de Validade:</label>
            <input type="date" name="data_validade" class="form-control" value="<?php echo $produto['data_validade']; ?>">
            <small>Valor anterior: <?php echo $produto['data_validade']; ?></small>
        </div>
       
        <button type="submit" class="btn btn-success">Salvar Alterações</button>
    </form>
</div>