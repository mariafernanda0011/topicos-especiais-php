<?php
    session_start();

    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }

    require_once __DIR__ . '/../banco/conexao.php';

    $nome_usuario = $_SESSION['usuario_nome'] ?? 'Usuário';
    $usuarios = [];

    $sql = "SELECT id, nome, email FROM usuario ORDER BY id DESC";
    $resultado = $conexao_sistema->query($sql);

    if ($resultado) {
        while ($linha = $resultado->fetch_assoc()) {
            $usuarios[] = $linha;
        }
        $resultado->free();
    }

    $conexao_sistema->close();
    if (isset($conexao_aplicacao)) {
        $conexao_aplicacao->close();
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar Usuários</title>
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
    </style>
</head>

<body class="bg-white">

    <header class="navbar navbar-dark navbar-azul-escuro fixed-top px-4 shadow-sm">
        <a href="home.php" class="navbar-brand fw-bold fs-3 mb-0 text-decoration-none">Sistema de Produtos</a>

        <div class="d-flex align-items-center gap-3 text-white">
            <span>Olá, <?= htmlspecialchars($nome_usuario) ?>!</span>
            <a href="../controller/logout.php" class="btn btn-danger px-3">
                <i class="bi bi-box-arrow-right"></i> Sair
            </a>
        </div>
    </header>

    <main class="container py-5">
        <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
            <div>
                <h1 class="h3 mb-1">Usuários Cadastrados</h1>
                <p class="text-muted mb-0">Consulta simples na base do sistema.</p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>E-mail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($usuarios) === 0): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        Nenhum usuário encontrado.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($usuarios as $u): ?>
                                    <tr>
                                        <td><?= (int) $u['id'] ?></td>
                                        <td><?= htmlspecialchars($u['nome']) ?></td>
                                        <td><?= htmlspecialchars($u['email']) ?></td>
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