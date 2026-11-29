<?php
    session_start();

    if (!isset($_SESSION['usuario_id'])) {
        header('Location: /projeto/view/login.php');
        exit;
    }

    require_once __DIR__ . '/../banco/conexao.php';

    $nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
    $sucesso = $_SESSION['flash_sucesso'] ?? null;
    $erro = $_SESSION['flash_erro'] ?? null;
    unset($_SESSION['flash_sucesso'], $_SESSION['flash_erro']);

    $produtos = [];
    $sql = "SELECT id, nome, preco, quantidade, descricao FROM produtos ORDER BY id DESC";
    $resultado = $conexao_aplicacao->query($sql);

    if ($resultado) {
        while ($linha = $resultado->fetch_assoc()) {
            $produtos[] = $linha;
        }
        $resultado->free();
    }

    $conexao_aplicacao->close();
    $conexao_sistema->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Produtos</title>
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
            <h1 class="h3 mb-1">Listar Produtos</h1>
            <p class="text-muted mb-0">Produtos registados na base de dados de aplicação.</p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <a href="/projeto/view/listar_produto.php" class="btn btn-primary btn-lg w-100 py-3 fs-4">
                    <i class="bi bi-list-ul me-2"></i>Listar Produtos
                </a>
            </div>
            <div class="col-12 col-md-6">
                <a href="/projeto/view/cadastro_produto.php" class="btn btn-outline-success btn-lg w-100 py-3 fs-4">
                    <i class="bi bi-plus-circle me-2"></i>Cadastrar Produto
                </a>
            </div>
        </div>

        <?php if ($sucesso): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($sucesso) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
        <?php endif; ?>

        <?php if ($erro): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($erro) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Preço</th>
                                <th>Quantidade</th>
                                <th>Descrição</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($produtos) === 0): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Nenhum produto encontrado.
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?= (int) $produto['id'] ?></td>
                                <td><?= htmlspecialchars($produto['nome']) ?></td>
                                <td>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></td>
                                <td><?= (int) $produto['quantidade'] ?></td>
                                <td><?= htmlspecialchars($produto['descricao'] ?? '') ?></td>
                                <td class="text-center">
                                    <form action="/projeto/controller/produto.php" method="POST" class="d-inline"
                                        onsubmit="return confirm('Deseja realmente excluir este produto?');">
                                        <input type="hidden" name="acao" value="deletar">
                                        <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                            title="Excluir produto">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>