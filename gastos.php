<?php
session_start();
require 'backend/conexao.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$uid = $_SESSION['user_id'];
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Registrar Gasto</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container" style="width:450px;">
  <h2>Registrar Gasto</h2>
  <form action="backend/salvar_gasto.php" method="POST">
    <input type="text" name="descricao" placeholder="Descrição" required>
    <input type="number" step="0.01" name="valor" placeholder="Valor (R$)" required>
    <label style="color:#d4af37;">Categoria:</label>
    <select name="categoria" required>
      <option value="">Selecione</option>
<?php
$padrao = $conexao->query("SELECT * FROM categorias_padrao");
while($c = $padrao->fetch_assoc()){
    echo "<option value='".htmlspecialchars($c['nome'])."'>".htmlspecialchars($c['nome'])."</option>";
}
?>
      <option value="Outros">Outros</option>
    </select>
    <label style="color:#d4af37;">Data:</label>
    <input type="date" name="data_gasto" required>
    <label style="color:#d4af37;">Parcelas:</label>
    <input type="number" name="parcelas" min="1" max="120" value="1" required>
    <button type="submit">Salvar</button>
  </form>
</div>
</body>
</html>