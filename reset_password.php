<?php include 'header.php'; ?>
<?php $email = isset($_GET['email']) ? $_GET['email'] : ''; ?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Redefinir Senha</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container-small">
  <h2 style="color:#d4af37; text-align:center;">Redefinir Senha</h2>
  <form action="backend/process_reset.php" method="POST">
    <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
    <input type="text" name="codigo" placeholder="Código recebido" required>
    <input type="password" name="senha" placeholder="Nova senha" required>
    <input type="password" name="confirmar" placeholder="Confirmar senha" required>
    <button type="submit">Redefinir senha</button>
  </form>
</div>
</body>
</html>