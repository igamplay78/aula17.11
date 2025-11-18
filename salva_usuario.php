<?php
include "conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = password_hash($_POST['senha'], PASSWORD_BCRYPT);

$sql = "INSERT INTO tb_usuario (nome, email, senha) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($con, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $senha);
    if (mysqli_stmt_execute($stmt)) {
        header("location: login_usuario.php");
    } else {
        echo "Erro ao cadastrar: " . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Erro na preparação da consulta: " . mysqli_error($con);
}
mysqli_close($con);
?>