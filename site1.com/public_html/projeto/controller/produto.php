<?php
    session_start();

    if (!isset($_SESSION['usuario_id'])) {
        header('Location: /projeto/view/login.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: /projeto/view/listar_produto.php');
        exit;
    }

    require_once __DIR__ . '/../banco/conexao.php';

    $acao = $_POST['acao'] ?? '';

    if ($acao === 'cadastrar') {
        $nome       = trim($_POST['nome'] ?? '');
        $preco      = str_replace(',', '.', trim($_POST['preco'] ?? '0'));
        $quantidade = (int) ($_POST['quantidade'] ?? 0);
        $descricao  = trim($_POST['descricao'] ?? '');

        if ($nome === '' || !is_numeric($preco) || (float) $preco < 0 || $quantidade < 0) {
            $_SESSION['flash_erro'] = 'Preencha Nome, Preço e Quantidade com valores válidos.';
            $conexao_aplicacao->close();
            $conexao_sistema->close();
            header('Location: /projeto/view/cadastro_produto.php');
            exit;
        }

        $precoFloat = (float) $preco;

        $stmt = $conexao_aplicacao->prepare(
            "INSERT INTO produtos (nome, preco, quantidade, descricao) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("sdis", $nome, $precoFloat, $quantidade, $descricao);

        if ($stmt->execute()) {
            $_SESSION['flash_sucesso'] = 'Produto cadastrado com sucesso!';
        } else {
            $_SESSION['flash_erro'] = 'Erro ao cadastrar produto: ' . $stmt->error;
        }

        $stmt->close();
        $conexao_aplicacao->close();
        $conexao_sistema->close();
        header('Location: /projeto/view/listar_produto.php');
        exit;
    }

    if ($acao === 'deletar') {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $stmt = $conexao_aplicacao->prepare("DELETE FROM produtos WHERE id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                $_SESSION['flash_sucesso'] = 'Produto excluído com sucesso!';
            } else {
                $_SESSION['flash_erro'] = 'Erro ao excluir produto: ' . $stmt->error;
            }

            $stmt->close();
        }

        $conexao_aplicacao->close();
        $conexao_sistema->close();
        header('Location: /projeto/view/listar_produto.php');
        exit;
    }

    $conexao_aplicacao->close();
    $conexao_sistema->close();
    header('Location: /projeto/view/listar_produto.php');
    exit;
?>