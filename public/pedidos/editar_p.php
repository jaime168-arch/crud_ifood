<?php
require_once '../../infra/conexao.php';

$id = $_GET['id'] ?? null;
$stmt = $conn->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) { header("Location: listar_p.php"); exit; }

$clientes = $conn->query("SELECT id, nome FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
$restaurantes = $conn->query("SELECT id, nome FROM restaurantes")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE pedidos SET cliente_id = ?, restaurante_id = ?, valor = ?, status = ? WHERE id = ?");
    $stmt->execute([$_POST['cliente_id'], $_POST['restaurante_id'], $_POST['valor'], $_POST['status'], $id]);
    header("Location: listar_p.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Pedido</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <h2>Editar Pedido #<?= $pedido['id'] ?></h2>
    <form method="POST">
        <label>Cliente:</label>
        <select name="cliente_id" required>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $pedido['cliente_id'] == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Restaurante:</label>
        <select name="restaurante_id" required>
            <?php foreach ($restaurantes as $r): ?>
                <option value="<?= $r['id'] ?>" <?= $pedido['restaurante_id'] == $r['id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['nome']) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="number" step="0.01" name="valor" value="<?= $pedido['valor'] ?>" required>
        
        <label>Status:</label>
        <select name="status" required>
            <option value="Recebido" <?= $pedido['status'] == 'Recebido' ? 'selected' : '' ?>>Recebido</option>
            <option value="Em preparo" <?= $pedido['status'] == 'Em preparo' ? 'selected' : '' ?>>Em preparo</option>
            <option value="Entregue" <?= $pedido['status'] == 'Entregue' ? 'selected' : '' ?>>Entregue</option>
            <option value="Cancelado" <?= $pedido['status'] == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
        </select>

        <button type="submit">Atualizar Pedido</button>
    </form>
    <br><a href="listar_p.php">Cancelar</a>
</body>
</html>