<?php
include "conexao.php";
session_start();
if(!isset($_SESSION['id_usuario'])){
    header("location: login_usuario.php");
    exit;
}

$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$data_validade = $_POST['data_validade'];
$qt_estoque = $_POST['qt_estoque'];
$qt_minima = $_POST['qt_minima'];
$ultimo_preco = $_POST['ultimo_preco'];

$sql = "INSERT INTO tb_produto (nome, descricao, data_validade, qt_estoque, qt_minima, ultimo_preco) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssiss", $nome, $descricao, $data_validade, $qt_estoque, $qt_minima, $ultimo_preco);
    
    if (mysqli_stmt_execute($stmt)) {
        $id_produto = mysqli_insert_id($con);
        $id_usuario = $_SESSION['id_usuario'];
        $descricao_log = "Produto '$nome' cadastrado com estoque inicial de $qt_estoque.";

        $sql_log = "INSERT INTO tb_alteracoes (id_produto, id_usuario, alteracao_descricao) VALUES (?, ?, ?)";
        $stmt_log = mysqli_prepare($con, $sql_log);
        mysqli_stmt_bind_param($stmt_log, "iis", $id_produto, $id_usuario, $descricao_log);
        mysqli_stmt_execute($stmt_log);
        
        header("location: visualizar_estoque.php");
    } else {
        echo "Erro ao salvar produto: " . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Erro na preparação da consulta: " . mysqli_error($con);
}
mysqli_close($con);
?>