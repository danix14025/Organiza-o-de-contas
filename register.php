<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Registrar</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container-small">
    <h2 style="color:#d4af37; text-align:center;">Criar Conta</h2>
    <form action="backend/register.php" method="POST">
        <input type="text" name="nome" placeholder="Seu nome" required>
        <input type="email" name="email" placeholder="Seu e-mail" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Registrar</button>
    </form>
    <p style="text-align:center;"><a href="login.php">Já tenho conta</a></p>
</div>
</body>
</html>