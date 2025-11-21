<?php
session_start();
require 'backend/conexao.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['user_id'];
$gasto_id = intval($_GET['id']);
$res = $conexao->query("SELECT * FROM gastos WHERE id=$gasto_id AND usuario_id=$uid");
if (!$res || $res->num_rows == 0) {
    header('Location: listar_gastos.php');
    exit;
}
$g = $res->fetch_assoc();
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Parcelas</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
  <h2><?=htmlspecialchars($g['descricao'])?></h2>
  <p style="color:#d4af37;">Total de parcelas: <?=$g['parcelas_total']?></p>
  <table>
    <tr><th>#</th><th>Valor</th><th>Vencimento</th><th>Status</th><th>Ação</th></tr>
<?php
$parcelas = $conexao->query("SELECT * FROM parcelas WHERE gasto_id=$gasto_id ORDER BY numero_parcela ASC");
while ($p = $parcelas->fetch_assoc()) {
    $status = $p['pago'] ? '<span style="color:lightgreen;">Paga</span>' : '<span style="color:red;">Pendente</span>';
    echo "<tr>
            <td>{$p['numero_parcela']}/{$g['parcelas_total']}</td>
            <td>R$ ".number_format($p['valor'],2,',','.')."</td>
            <td>{$p['data_vencimento']}</td>
            <td>$status</td>
            <td>".($p['pago'] ? '-' : "<a href='pagar_parcela.php?id={$p['id']}'>Marcar paga</a>"))."</td>
          </tr>";
}
?>
  </table>
  <p><a href="listar_gastos.php">Voltar</a></p>
</div>
</body>
</html>