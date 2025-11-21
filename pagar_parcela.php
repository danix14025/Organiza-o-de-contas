<?php
session_start();
require 'backend/conexao.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$uid = $_SESSION['user_id'];
$id = intval($_GET['id']);
// Verificar se a parcela pertence ao usuário
$res = $conexao->query("SELECT p.id FROM parcelas p JOIN gastos g ON g.id=p.gasto_id WHERE p.id=$id AND g.usuario_id=$uid");
if ($res && $res->num_rows > 0) {
    $conexao->query("UPDATE parcelas SET pago=1 WHERE id=$id");
}
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'listar_parcelas_mes.php';
header('Location: ' . $referer);
exit;
?>