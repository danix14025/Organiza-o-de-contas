<?php
session_start();
?>
<nav>
    <a href="index.php">Home</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="painel.php">Painel</a>
        <a href="gastos.php">Registrar Gasto</a>
        <a href="listar_gastos.php">Meus Gastos</a>
        <a href="listar_parcelas_mes.php">Parcelas do mês</a>
        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
            <a href="admin/admin.php">Admin</a>
        <?php endif; ?>
        <a href="backend/logout.php">Sair</a>
    <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Registrar</a>
    <?php endif; ?>
</nav>