<?php
require_once '../../infra/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO restaurantes (nome, categoria, telefone, endereco) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['nome'], $_POST['categoria'], $_POST['telefone'], $_POST['endereco']]);
    header("Location: listar_r.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Restaurante</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <h2>Cadastrar Restaurante</h2>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome do Restaurante" required>
        <input type="text" name="categoria" placeholder="Categoria (ex: Lanches, Pizza)" required>
        <input type="text" name="telefone" placeholder="Telefone">
        <input type="text" name="endereco" placeholder="Endereço">
        <button type="submit">Salvar</button>
    </form>
    <br><a href="listar_r.php">Voltar para a Lista</a>
</body>
</html>