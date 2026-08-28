<?php
require_once '../../infra/conexao.php';
$clientes = $conn->query("SELECT * FROM clientes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <a href="../../index.php">← Início</a> | <a href="cadastrar_c.php">+ Novo Cliente</a>
    <h2>Lista de Clientes</h2>
    <table>
        <tr>
            <th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Endereço</th><th>Ações</th>
        </tr>
        <?php foreach ($clientes as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['nome']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td><?= htmlspecialchars($c['telefone']) ?></td>
            <td><?= htmlspecialchars($c['endereco']) ?></td>
            <td>
                <a href="editar_c.php?id=<?= $c['id'] ?>">Editar</a>
                <a href="excluir_c.php?id=<?= $c['id'] ?>" onclick="return confirm('Excluir cliente?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>