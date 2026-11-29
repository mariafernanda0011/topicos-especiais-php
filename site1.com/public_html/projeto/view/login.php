<?php
    session_start();

    $mensagemSucesso = $_SESSION['sucesso_cadastro'] ?? null;
    unset($_SESSION['sucesso_cadastro']);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100">

    <div class="container p-4 mx-auto" style="max-width: 500px;">
        <div class="card p-5 shadow d-flex flex-column" style="min-height: 600px;">

            <?php if ($mensagemSucesso): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($mensagemSucesso) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
            <?php endif; ?>

            <header class="text-center">
                <img src="/assets/logo IF.png" class="img-fluid" style="max-width: 150px;" alt="Logo do IFNMG">
            </header>

            <form class="mt-auto d-flex flex-column flex-grow-1 justify-content-between"
                action="/projeto/controller/usuario.php" method="POST">
                <input type="hidden" name="acao" value="login">

                <div class="mt-auto d-flex flex-column">
                    <section class="mb-3">
                        <label class="fw-bold" for="email">Email:</label>
                        <input type="email" class="form-control form-control-lg" placeholder="seuemail@gmail.com"
                            name="email" id="email" required>
                    </section>

                    <section class="mb-3">
                        <label class="fw-bold" for="senha">Senha:</label>
                        <input type="password" class="form-control form-control-lg" placeholder="******" name="senha"
                            id="senha" required>
                    </section>
                </div>

                <footer class="mt-auto d-flex flex-column gap-3">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold">Entrar</button>
                    <a href="cadastro_usuario.php" class="btn btn-secondary btn-lg fw-bold">
                        Fazer Cadastro
                    </a>
                </footer>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>