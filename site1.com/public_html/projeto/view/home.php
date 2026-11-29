<?php

    session_start();

    // Verificando se o usuário está autenticado
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }

    $nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
    body {
        padding-top: 64px;
        background-color: #ffffff;
    }

    .navbar-azul-escuro {
        background-color: #0b2e59;
    }

    .btn-acao {
        border-width: 2px;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    </style>
</head>

<body class="bg-light">

    <header class="navbar navbar-dark navbar-azul-escuro fixed-top px-4 p-6 shadow-sm">
        <a href="home.php" class="navbar-brand fw-bold fs-3 mb-0 text-decoration-none">Sistema de Produtos</a>

        <div class="d-flex align-items-center gap-3 text-white">
            <span>Olá, <?= htmlspecialchars($nome_usuario) ?>!</span>
            <a href="../controller/logout.php" class="btn btn-danger px-3">
                <i class="bi bi-box-arrow-right"></i> Sair
            </a>
        </div>
    </header>

    <main class="container py-5">
        <div
            class="d-flex flex-column flex-md-row align-items-md-center justify-content-between border-bottom pb-3 mb-4 gap-2">
            <div>
                <h1 class="h3 mb-1">Seja bem-vindo(a) ao sistema!</h1>
                <p class="text-muted mb-0">Selecione uma ação para gerenciar os produtos.</p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <a href="listar_produto.php" class="btn btn-acao btn-primary btn-lg w-100 py-3 fs-4">
                    <i class="bi bi-list-ul me-2"></i>Listar Produtos
                </a>
            </div>
            <div class="col-12 col-md-6">
                <a href="cadastro_produto.php" class="btn btn-acao btn-success btn-lg w-100 py-3 fs-4">
                    <i class="bi bi-plus-circle me-2"></i> Cadastrar Produto
                </a>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>