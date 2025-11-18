<?php
include "conexao.php";
session_start();
if(!isset($_SESSION['email'])){
    header("location: login_usuario.php");
    exit;
}
include "menu.php";
?>
<style>
    .estoque-baixo {
        background-color: #F8D7DA;
        color: #721C24;
        font-weight: bold;
    }
</style>
<div class="container">
    <h2>Estoque Atual</h2>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Quantidade</th>
                <th>Validade</th>
                <th>Estoque Mínimo</th>
                <th>Preço</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT nome, qt_estoque, data_validade, qt_minima, ultimo_preco FROM tb_produto ORDER BY nome";
            $resultado = mysqli_query($con, $sql);

            if(mysqli_num_rows($resultado) > 0) {
                while($produto = mysqli_fetch_assoc($resultado)) {
                    $classe_css = "";
                    if ($produto['qt_estoque'] < $produto['qt_minima']) {
                        $classe_css = "estoque-baixo";
                    }
                    
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($produto['nome']) . "</td>";
                    echo "<td class='$classe_css'>" . $produto['qt_estoque'] . "</td>";
                    echo "<td>" . ($produto['data_validade'] ? date('d/m/Y', strtotime($produto['data_validade'])) : 'N/A') . "</td>";
                    echo "<td>" . $produto['qt_minima'] . "</td>";
                    echo "<td>R$ " . number_format($produto['ultimo_preco'], 2, ',', '.') . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Nenhum produto cadastrado.</td></tr>";
            }
            mysqli_close($con);
            ?>
        </tbody>
    </table>
</div>