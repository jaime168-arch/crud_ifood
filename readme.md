# CRUD iFood - Sistema de Gerenciamento de Pedidos

Este repositório contém o código-fonte de um sistema web de gerenciamento de pedidos inspirado no **iFood**, desenvolvido utilizando **PHP (CONN)** e **MySQL**. 

O projeto foi organizado com uma estrutura de pastas limpa, dividida por responsabilidade (Infraestrutura, Banco de Dados, Estilos e Páginas Públicas).

---

## Sumário
- [Estrutura de Pastas](#-estrutura-de-pastas)
- [Funcionalidades](#-funcionalidades)
- [Estrutura do Banco de Dados](#-estrutura-do-banco-de-dados)
- [Tecnologias Utilizadas](#-tecnologias-utilizadas)
- [Como Executar o Projeto](#-como-executar-o-projeto)
- [Consultas SQL (JOIN)](#-consultas-sql-join)
- [Desafio Extra](#-desafio-extra)

---

## Estrutura de Pastas

```text
CRUD_IFOOD/
├── database/
│   └── banco.sql             # Script SQL de criação do banco e tabelas
├── infra/
│   └── conexao.php           # Conexão PDO com a variável $conn
├── public/
│   ├── clientes/             # CRUD de Clientes
│   │   ├── cadastrar_c.php
│   │   ├── editar_c.php
│   │   ├── excluir_c.php
│   │   └── listar_c.php
│   ├── restaurantes/         # CRUD de Restaurantes
│   │   ├── cadastrar_r.php
│   │   ├── editar_r.php
│   │   ├── excluir_r.php
│   │   └── listar_r.php
│   ├── pedidos/              # CRUD de Pedidos (Com JOIN)
│   │   ├── cadastrar_p.php
│   │   ├── editar_p.php
│   │   ├── excluir_p.php
│   │   └── listar_p.php
│   └── pedidos_cliente.php   # Desafio Extra: Filtro de pedidos por cliente
├── style/
│   └── style.css             # Estilização visual (Tema iFood)
├── index.php                 # Painel principal de navegação
└── readme.md                 # Documentação do projeto