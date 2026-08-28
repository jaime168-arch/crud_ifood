<?php
// Ativa erros para ajudar no desenvolvimento
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'infra/conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD iFood - Painel Principal</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <h1>🛵 Painel de Gerenciamento - iFood</h1>
    <p>Status da Conexão: <strong><?php echo isset($conn) ? 'Conectado ao Banco de Dados' : 'Erro de Conexão'; ?></strong></p>
    <hr>

    <nav>
        <h2>Menu de Navegação</h2>
        <ul>
            <li>
                <strong>Gestão de Clientes:</strong>
                <a href="public/clientes/listar_c.php">Listar Clientes</a> | 
                <a href="public/clientes/cadastrar_c.php">+ Cadastrar Cliente</a>
            </li>
            <br>
            <li>
                <strong>Gestão de Restaurantes:</strong>
                <a href="public/restaurantes/listar_r.php">Listar Restaurantes</a> | 
                <a href="public/restaurantes/cadastrar_r.php">+ Cadastrar Restaurante</a>
            </li>
            <br>
            <li>
                <strong>Gestão de Pedidos (Com JOIN):</strong>
                <a href="public/pedidos/listar_p.php">Listar Todos os Pedidos</a> | 
                <a href="public/pedidos/cadastrar_p.php">+ Novo Pedido</a>
            </li>
            <br>
            <li>
                <strong>Desafio Extra:</strong>
                <a href="public/pedidos_cliente.php">Consultar Pedidos por Cliente</a>
            </li>
        </ul>
    </nav>
</body>
</html>