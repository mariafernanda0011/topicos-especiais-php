<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>

</head>

<body>
    <form class="container pt-4" style="max-width: 700px; min-height: 500px;" action="../controller/usuario.php" method="POST">

        <div class="card p-5 shadow">
            <header class="text-center">
                <img src="/assets/logo IF.png" class="img-fluid" style="max-width: 100px;" alt="Logo do IFNMG">
            </header>

            <section class="mb-3">
                <label class="fw-bold">Nome completo: </label>
                <input type="text" class="form-control" name="nome" id="nome" value="" required>
            </section>

            <section class="mb-3">
                <label class="fw-bold">E-mail: </label>
                <input type="email" class="form-control" placeholder="seuemail@gmail.com" name="email" id="email"
                    value="" required>
            </section>

            <section class="mb-3">
                <label class="fw-bold">Senha: </label>
                <input type="password" class="form-control" placeholder="******" name="senha" id="senha" value=""
                    required>
            </section>

            <section class="form-check mb-5">
                <input class="form-check-input" type="checkbox" name="termos" id="termos" value="aceito" required>
                <label class="form-check-label fw-bold" for="termos">Aceitar termos de Uso</label>
            </section>

            <br>

            <footer class="d-flex justify-content-end gap-2">
                <input type="submit" class="btn btn-success fw-bold" value="Enviar" />
                <input type="reset" class="btn btn-secondary fw-bold" value="Limpar Formulário" />
            </footer>
        </div>
    </form>

</body>

</html>