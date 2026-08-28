<?php
require_once '../../infra/conexao.php';

$id = $_GET['id'] ?? null;
$stmt = $conn->prepare("SELECT * FROM restaurantes WHERE id = ?");
$stmt->execute([$id]);
$restaurante = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$restaurante) { header("Location: listar_r.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE restaurantes SET nome = ?, categoria = ?, telefone = ?, endereco = ? WHERE id = ?");
    $stmt->execute([$_POST['nome'], $_POST['categoria'], $_POST['telefone'], $_POST['endereco'], $id]);
    header("Location: listar_r.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Restaurante</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <h2>Editar Restaurante</h2>
    <form method="POST">
        <input type="text" name="nome" value="<?= htmlspecialchars($restaurante['nome']) ?>" required>
        <input type="text" name="categoria" value="<?= htmlspecialchars($restaurante['categoria']) ?>" required>
        <input type="text" name="telefone" value="<?= htmlspecialchars($restaurante['telefone']) ?>">
        <input type="text" name="endereco" value="<?= htmlspecialchars($restaurante['endereco']) ?>">
        <button type="submit">Atualizar</button>
    </form>
    <br><a href="listar_r.php">Cancelar</a>
</body>
</html>