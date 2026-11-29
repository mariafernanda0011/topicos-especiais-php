<?php
    session_start();

    if (!isset($_SESSION['usuario_id'])) {
        header('Location: /projeto/view/login.php');
        exit;
    }

    $nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
    $erro = $_SESSION['flash_erro'] ?? null;
    unset($_SESSION['flash_erro']);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
    body {
        padding-top: 72px;
        background-color: #f8f9fa;
    }

    .navbar-azul-escuro {
        background-color: #0b2e59;
    }
    </style>
</head>

<body class="bg-light">

    <header class="navbar navbar-dark navbar-azul-escuro fixed-top px-4 shadow-sm">
        <a href="home.php" class="navbar-brand fw-bold fs-3 mb-0 text-decoration-none">Sistema de Produtos</a>

        <div class="d-flex align-items-center gap-3 text-white">
            <span>Olá, <?= htmlspecialchars($nome_usuario) ?>!</span>
            <a href="/projeto/controller/logout.php" class="btn btn-danger px-3">
                <i class="bi bi-box-arrow-right"></i> Sair
            </a>
        </div>
    </header>

    <main class="container py-5">
        <div class="border-bottom pb-3 mb-4">
            <h1 class="h3 mb-1">Cadastrar Produto</h1>
            <p class="text-muted mb-0">Preencha os dados para gravar na base de dados de aplicação.</p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <a href="/projeto/view/listar_produto.php" class="btn btn-outline-primary btn-lg w-100 py-3 fs-4">
                    <i class="bi bi-list-ul me-2"></i>Listar Produtos
                </a>
            </div>
            <div class="col-12 col-md-6">
                <a href="/projeto/view/cadastro_produto.php" class="btn btn-success btn-lg w-100 py-3 fs-4">
                    <i class="bi bi-plus-circle me-2"></i>Cadastrar Produto
                </a>
            </div>
        </div>

        <?php if ($erro): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($erro) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form action="/projeto/controller/produto.php" method="POST">
                    <input type="hidden" name="acao" value="cadastrar">

                    <div class="mb-3">
                        <label for="nome" class="form-label fw-semibold">Nome</label>
                        <input type="text" class="form-control" id="nome" name="nome" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="preco" class="form-label fw-semibold">Preço</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="preco" name="preco"
                                required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="quantidade" class="form-label fw-semibold">Quantidade</label>
                            <input type="number" min="0" class="form-control" id="quantidade" name="quantidade"
                                required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="descricao" class="form-label fw-semibold">Descrição</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success px-4">
                        Salvar Produto
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>