<?php
session_start();
require 'backend/conexao.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$uid = $_SESSION['user_id'];
$nome = $_SESSION['user_name'];

$ano = date('Y'); $mes = date('m');
$res1 = $conexao->query("SELECT IFNULL(SUM(valor),0) AS total_mes FROM gastos WHERE usuario_id=$uid AND MONTH(data_gasto)=$mes AND YEAR(data_gasto)=$ano");
$total_mes = $res1->fetch_assoc()['total_mes'];
$res2 = $conexao->query("SELECT IFNULL(SUM(valor),0) AS total_geral FROM gastos WHERE usuario_id=$uid");
$total_geral = $res2->fetch_assoc()['total_geral'];
$res3 = $conexao->query("SELECT COUNT(*) AS ativas FROM parcelas p JOIN gastos g ON g.id=p.gasto_id WHERE g.usuario_id=$uid AND p.pago=0");
$parcelas_ativas = $res3->fetch_assoc()['ativas'];
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Painel</title>
<link rel="stylesheet" href="css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container">
  <h2>Olá, <?=htmlspecialchars($nome)?> 👋</h2>
  <div style="display:flex; gap:20px; margin-bottom:18px;">
    <div style="flex:1; padding:15px; border:2px solid #d4af37; border-radius:8px; text-align:center;">
      <h4 style="color:#d4af37">Este mês</h4>
      <p>R$ <?=number_format($total_mes,2,",",".")?></p>
    </div>
    <div style="flex:1; padding:15px; border:2px solid #d4af37; border-radius:8px; text-align:center;">
      <h4 style="color:#d4af37">Total geral</h4>
      <p>R$ <?=number_format($total_geral,2,",",".")?></p>
    </div>
    <div style="flex:1; padding:15px; border:2px solid #d4af37; border-radius:8px; text-align:center;">
      <h4 style="color:#d4af37">Parcelas ativas</h4>
      <p><?=$parcelas_ativas?></p>
    </div>
  </div>

  <div style="padding:15px; border:2px solid #d4af37; border-radius:8px;">
    <h3 style="color:#d4af37; text-align:center;">Gastos — últimos 12 meses</h3>
    <canvas id="chartMonthly" style="max-height:320px;"></canvas>
  </div>

  <p style="margin-top:14px;"><a href="gastos.php" style="color:#d4af37;">Adicionar gasto</a> • <a href="listar_gastos.php" style="color:#d4af37;">Ver todos</a></p>
</div>

<script>
fetch('api/monthly_summary.php')
  .then(r=>r.json())
  .then(data=>{
    const ctx = document.getElementById('chartMonthly').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: data.labels,
        datasets: [{
          label: 'Gasto (R$)',
          data: data.values,
          borderWidth: 1,
          backgroundColor: 'rgba(212,175,55,0.7)'
        }]
      },
      options: {
        scales: { y: { beginAtZero:true } }
      }
    });
  });
</script>
</body>
</html>