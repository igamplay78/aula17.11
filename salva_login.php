<?php
include "conexao.php";
session_start();

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT id, email, senha FROM tb_usuario WHERE email = ?";
$stmt = mysqli_prepare($con, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    
    if ($usuario = mysqli_fetch_assoc($resultado)) {
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['email'] = $usuario['email'];
            $_SESSION['id_usuario'] = $usuario['id'];
            header("location: ola.php");
        } else {
            echo "Senha incorreta.";
            echo "<a href='login_usuario.php'>Voltar</a>";
        }
    } else {
        echo "Usuário não encontrado.";
        echo "<a href='login_usuario.php'>Voltar</a>";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($con);
?>