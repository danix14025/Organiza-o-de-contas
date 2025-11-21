<?php
session_start();
require 'backend/conexao.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$usuario_id = $_SESSION['user_id'];
$ano = date('Y'); $mes = date('m');
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Parcelas do mês</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
  <h2>Parcelas do mês</h2>
  <p style="color:#d4af37;"><?= str_pad($mes, 2, '0', STR_PAD_LEFT) ?>/<?= $ano ?></p>
  <table>
    <tr><th>Gasto</th><th>Parcela</th><th>Valor</th><th>Vencimento</th><th>Status</th><th>Ação</th></tr>
<?php
$sql = "SELECT p.*, g.descricao, g.parcelas_total FROM parcelas p JOIN gastos g ON g.id = p.gasto_id WHERE g.usuario_id = $usuario_id AND MONTH(p.data_vencimento) = $mes AND YEAR(p.data_vencimento) = $ano ORDER BY p.data_vencimento ASC";
$query = $conexao->query($sql);
while ($p = $query->fetch_assoc()) {
    $status = $p['pago'] ? '<span style="color:lightgreen;">Paga</span>' : '<span style="color:red;">Pendente</span>';
    echo "<tr>
            <td>".htmlspecialchars($p['descricao'])."</td>
            <td>{$p['numero_parcela']}/{$p['parcelas_total']}</td>
            <td>R$ ".number_format($p['valor'],2,',','.')."</td>
            <td>{$p['data_vencimento']}</td>
            <td>$status</td>
            <td>".($p['pago'] ? '-' : "<a href='pagar_parcela.php?id={$p['id']}'>Marcar paga</a>")."</td>
          </tr>";
}
?>
  </table>
</div>
</body>
</html>