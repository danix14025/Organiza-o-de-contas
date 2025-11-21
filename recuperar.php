<?php include 'header.php'; ?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Recuperar Senha</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container-small">
  <h2 style="color:#d4af37; text-align:center;">Recuperar Senha</h2>
  <form action="backend/enviar_codigo.php" method="POST">
    <input type="email" name="email" placeholder="Digite seu email" required>
    <button type="submit">Enviar código de recuperação</button>
  </form>
  <p style="text-align:center;"><a href="login.php">Voltar ao login</a></p>
</div>
</body>
</html>