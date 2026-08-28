<?php
require_once '../../infra/conexao.php';
$restaurantes = $conn->query("SELECT * FROM restaurantes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Restaurantes</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <a href="../../index.php">← Início</a> | <a href="cadastrar_r.php">+ Novo Restaurante</a>
    <h2>Lista de Restaurantes</h2>
    <table>
        <tr>
            <th>ID</th><th>Nome</th><th>Categoria</th><th>Telefone</th><th>Endereço</th><th>Ações</th>
        </tr>
        <?php foreach ($restaurantes as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['nome']) ?></td>
            <td><?= htmlspecialchars($r['categoria']) ?></td>
            <td><?= htmlspecialchars($r['telefone']) ?></td>
            <td><?= htmlspecialchars($r['endereco']) ?></td>
            <td>
                <a href="editar_r.php?id=<?= $r['id'] ?>">Editar</a>
                <a href="excluir_r.php?id=<?= $r['id'] ?>" onclick="return confirm('Excluir restaurante?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>