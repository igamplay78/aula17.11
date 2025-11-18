<?php
$con = mysqli_connect("localhost","root","","bd_estoque");
if(!$con){
    echo "Erro de conexão ".mysqli_connect_error();
}
?>