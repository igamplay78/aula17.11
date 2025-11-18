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
    <h2>Registrar Movimentação / Alteração</h2>
    <p>Selecione o produto que deseja alterar:</p>
    
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Estoque Atual</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT id, nome, qt_estoque FROM tb_produto ORDER BY nome";
            $resultado = mysqli_query($con, $sql);

            if(mysqli_num_rows($resultado) > 0) {
                while($produto = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($produto['nome']) . "</td>";
                    echo "<td>" . $produto['qt_estoque'] . "</td>";
                    echo "<td><a href='editar_produto.php?id=" . $produto['id'] . "' class='btn btn-primary btn-sm'>Alterar</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3'>Nenhum produto cadastrado.</td></tr>";
            }
            mysqli_close($con);
            ?>
        </tbody>
    </table>
</div>