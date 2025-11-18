<?php
include "conexao.php";
session_start();
if(!isset($_SESSION['email'])){
    header("location: login_usuario.php");
    exit;
}
include "menu.php";
?>
<h1>Seja bem-vindo ao Sistema de Estoque</h1>