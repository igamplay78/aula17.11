<?php
include "conexao.php";
session_start();
if(!isset($_SESSION['id_usuario']) || !isset($_POST['id_produto'])){
    header("location: login_usuario.php");
    exit;
}

$id_produto = $_POST['id_produto'];
$id_usuario = $_SESSION['id_usuario'];

$nova_qt_estoque = $_POST['qt_estoque'];
$novo_preco = $_POST['ultimo_preco'];
$nova_validade = $_POST['data_validade'];

// 1. Buscar dados antigos
$sql_old = "SELECT qt_estoque, ultimo_preco, data_validade FROM tb_produto WHERE id = ?";
$stmt_old = mysqli_prepare($con, $sql_old);
mysqli_stmt_bind_param($stmt_old, "i", $id_produto);
mysqli_stmt_execute($stmt_old);
$resultado_old = mysqli_stmt_get_result($stmt_old);
$produto_old = mysqli_fetch_assoc($resultado_old);
mysqli_stmt_close($stmt_old);

$alteracoes_log = [];

// 2. Verificar e logar alterações
if ($produto_old['qt_estoque'] != $nova_qt_estoque) {
    $alteracoes_log[] = "Quantidade alterada de " . $produto_old['qt_estoque'] . " para $nova_qt_estoque.";
}
if ($produto_old['ultimo_preco'] != $novo_preco) {
    $alteracoes_log[] = "Preço alterado de " . $produto_old['ultimo_preco'] . " para $novo_preco.";
}
if ($produto_old['data_validade'] != $nova_validade) {
    $alteracoes_log[] = "Validade alterada de " . $produto_old['data_validade'] . " para $nova_validade.";
}

if (empty($alteracoes_log)) {
    header("location: registro_movimentacoes.php");
    exit;
}

// 3. Atualizar o produto
$sql_update = "UPDATE tb_produto SET qt_estoque = ?, ultimo_preco = ?, data_validade = ? WHERE id = ?";
$stmt_update = mysqli_prepare($con, $sql_update);
mysqli_stmt_bind_param($stmt_update, "issi", $nova_qt_estoque, $novo_preco, $nova_validade, $id_produto);
$sucesso_update = mysqli_stmt_execute($stmt_update);
mysqli_stmt_close($stmt_update);

// 4. Inserir o log
if ($sucesso_update) {
    $descricao_log = implode(" | ", $alteracoes_log);
    
    $sql_log = "INSERT INTO tb_alteracoes (id_produto, id_usuario, alteracao_descricao) VALUES (?, ?, ?)";
    $stmt_log = mysqli_prepare($con, $sql_log);
    mysqli_stmt_bind_param($stmt_log, "iis", $id_produto, $id_usuario, $descricao_log);
    mysqli_stmt_execute($stmt_log);
    mysqli_stmt_close($stmt_log);
} else {
    echo "Erro ao atualizar o produto: " . mysqli_error($con);
}

mysqli_close($con);
header("location: visualizar_estoque.php");
?>