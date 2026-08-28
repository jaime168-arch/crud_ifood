<?php
require_once '../../infra/conexao.php';
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM pedidos WHERE id = ?");
    $stmt->execute([$id]);
}
header("Location: listar_p.php");
exit;