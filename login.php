<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container-small">
    <h2 style="color:#d4af37; text-align:center;">Login</h2>
    <form action="backend/login.php" method="POST">
        <input type="email" name="email" placeholder="Seu e-mail" required>
        <input type="password" name="senha" placeholder="Sua senha" required>
        <button type="submit">Entrar</button>
    </form>
    <p style="text-align:center;"><a href="recuperar.php">Esqueci minha senha</a></p>
    <p style="text-align:center;"><a href="register.php">Criar conta</a></p>
</div>
</body>
</html>