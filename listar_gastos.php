<?php
session_start();
require 'backend/conexao.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['user_id'];
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Meus Gastos</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
  <h2>Seus gastos</h2>
  <p><a href="gastos.php">+ Novo gasto</a> — <a href="listar_parcelas_mes.php">Parcelas do mês</a></p>
  <table>
    <tr><th>Data</th><th>Descrição</th><th>Categoria</th><th>Valor (R$)</th><th>Parcelas</th><th>Ações</th></tr>
<?php
$res = $conexao->query("SELECT * FROM gastos WHERE usuario_id = $uid ORDER BY criado_em DESC");
if ($res->num_rows == 0) {
    echo "<tr><td colspan='6'><small>Nenhum gasto registrado.</small></td></tr>";
} else {
    while ($g = $res->fetch_assoc()) {
        $parcelas_text = $g['parcelas_total'] > 1 ? ($g['parcelas_total'] - $g['parcelas_restantes'] + 1) ."/".$g['parcelas_total'] : "-";
        echo "<tr>
                <td>{$g['data_gasto']}</td>
                <td>".htmlspecialchars($g['descricao'])."</td>
                <td>".htmlspecialchars($g['categoria'])."</td>
                <td>".number_format($g['valor'],2,',','.')."</td>
                <td>$parcelas_text</td>
                <td>
                  <a href='editar_gasto.php?id={$g['id']}'>Editar</a> |
                  <a href='excluir_gasto.php?id={$g['id']}' onclick=\"return confirm('Excluir gasto?')\">Excluir</a> ";
        if ($g['parcelas_total'] > 1) echo "| <a href='parcelas.php?id={$g['id']}'>Ver parcelas</a>";
        echo "</td></tr>";
    }
}
?>
  </table>
</div>
</body>
</html>