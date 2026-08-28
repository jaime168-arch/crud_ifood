<?php
require_once '../infra/conexao.php';

$clientes = $conn->query("SELECT id, nome FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
$pedidos = [];
$cliente_nome = "";

if (isset($_GET['cliente_id']) && !empty($_GET['cliente_id'])) {
    $cliente_id = $_GET['cliente_id'];
    
    $st_c = $conn->prepare("SELECT nome FROM clientes WHERE id = ?");
    $st_c->execute([$cliente_id]);
    $cliente_nome = $st_c->fetchColumn();

    $stmt = $conn->prepare("SELECT p.id, r.nome AS restaurante_nome, p.valor, p.status, p.data_pedido
                           FROM pedidos p
                           INNER JOIN restaurantes r ON p.restaurante_id = r.id
                           WHERE p.cliente_id = ?
                           ORDER BY p.id DESC");
    $stmt->execute([$cliente_id]);
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Desafio Extra - Pedidos por Cliente</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <a href="../index.php">← Início</a>
    <h2>Desafio Extra: Consultar Pedidos por Cliente</h2>

    <form method="GET">
        <label>Selecione um Cliente:</label>
        <select name="cliente_id" onchange="this.form.submit()">
            <option value="">Selecione...</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (isset($_GET['cliente_id']) && $_GET['cliente_id'] == $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($cliente_nome): ?>
        <h3>Pedidos de: <?= htmlspecialchars($cliente_nome) ?></h3>
        <?php if (count($pedidos) > 0): ?>
            <table>
                <tr>
                    <th>Pedido</th><th>Restaurante</th><th>Valor</th><th>Status</th><th>Data</th>
                </tr>
                <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['restaurante_nome']) ?></td>
                    <td>R$ <?= number_format($p['valor'], 2, ',', '.') ?></td>
                    <td><?= htmlspecialchars($p['status']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($p['data_pedido'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Nenhum pedido encontrado para este cliente.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>