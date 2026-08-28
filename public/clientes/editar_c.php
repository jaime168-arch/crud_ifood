<?php
require_once '../../infra/conexao.php';

$id = $_GET['id'] ?? null;
$stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cliente) { header("Location: listar_c.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE clientes SET nome = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?");
    $stmt->execute([$_POST['nome'], $_POST['email'], $_POST['telefone'], $_POST['endereco'], $id]);
    header("Location: listar_c.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <h2>Editar Cliente</h2>
    <form method="POST">
        <input type="text" name="nome" value="<?= htmlspecialchars($cliente['nome']) ?>" required>
        <input type="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>" required>
        <input type="text" name="telefone" value="<?= htmlspecialchars($cliente['telefone']) ?>">
        <input type="text" name="endereco" value="<?= htmlspecialchars($cliente['endereco']) ?>">
        <button type="submit">Atualizar</button>
    </form>
    <br><a href="listar_c.php">Cancelar</a>
</body>
</html>