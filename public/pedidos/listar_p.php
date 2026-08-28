<?php
require_once '../../infra/conexao.php';

$query = "SELECT p.id, c.nome AS cliente_nome, r.nome AS restaurante_nome, p.valor, p.status, p.data_pedido
          FROM pedidos p
          INNER JOIN clientes c ON p.cliente_id = c.id
          INNER JOIN restaurantes r ON p.restaurante_id = r.id
          ORDER BY p.id DESC";
$pedidos = $conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Pedidos</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <a href="../../index.php">← Início</a> | <a href="cadastrar_p.php">+ Novo Pedido</a>
    <h2>Lista de Pedidos</h2>
    <table>
        <tr>
            <th>Pedido</th><th>Cliente</th><th>Restaurante</th><th>Valor</th><th>Status</th><th>Ações</th>
        </tr>
        <?php foreach ($pedidos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['cliente_nome']) ?></td>
            <td><?= htmlspecialchars($p['restaurante_nome']) ?></td>
            <td>R$ <?= number_format($p['valor'], 2, ',', '.') ?></td>
            <td><?= htmlspecialchars($p['status']) ?></td>
            <td>
                <a href="editar_p.php?id=<?= $p['id'] ?>">Editar</a>
                <a href="excluir_p.php?id=<?= $p['id'] ?>" onclick="return confirm('Excluir pedido?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>