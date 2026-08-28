<?php
require_once '../../infra/conexao.php';

$clientes = $conn->query("SELECT id, nome FROM clientes")->fetchAll(PDO::FETCH_ASSOC);
$restaurantes = $conn->query("SELECT id, nome FROM restaurantes")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO pedidos (cliente_id, restaurante_id, valor, status) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['cliente_id'], $_POST['restaurante_id'], $_POST['valor'], $_POST['status']]);
    header("Location: listar_p.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Pedido</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <h2>Cadastrar Pedido</h2>
    <form method="POST">
        <label>Cliente:</label>
        <select name="cliente_id" required>
            <option value="">Selecione...</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Restaurante:</label>
        <select name="restaurante_id" required>
            <option value="">Selecione...</option>
            <?php foreach ($restaurantes as $r): ?>
                <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nome']) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="number" step="0.01" name="valor" placeholder="Valor (ex: 45.90)" required>
        
        <label>Status:</label>
        <select name="status" required>
            <option value="Recebido">Recebido</option>
            <option value="Em preparo">Em preparo</option>
            <option value="Entregue">Entregue</option>
            <option value="Cancelado">Cancelado</option>
        </select>

        <button type="submit">Salvar Pedido</button>
    </form>
    <br><a href="listar_p.php">Voltar para a Lista</a>
</body>
</html>