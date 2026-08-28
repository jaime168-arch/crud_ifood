<?php
require_once '../../infra/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO clientes (nome, email, telefone, endereco) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['nome'], $_POST['email'], $_POST['telefone'], $_POST['endereco']]);
    header("Location: listar_c.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Cliente</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <h2>Cadastrar Cliente</h2>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="email" name="email" placeholder="E-mail" required>
        <input type="text" name="telefone" placeholder="Telefone">
        <input type="text" name="endereco" placeholder="Endereço">
        <button type="submit">Salvar</button>
    </form>
    <br><a href="listar_c.php">Voltar para a Lista</a>
</body>
</html>