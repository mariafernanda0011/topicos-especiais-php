<?php
    session_start();
    include __DIR__ . '/../banco/conexao.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: /projeto/view/cadatro_usuario');
        exit;
    }

    $acao = $_POST['acao'] ?? 'cadastrar';

    // Fluxo de Login
    if ($acao === 'login') {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (empty($email) || empty($senha)) {
            echo "<h4 style='color: red;'>Preencha todos os campos.</h4>";
            exit;
        }

        $senha_hash = hash('sha512', $senha);

        $sql = "SELECT id, nome, email FROM usuario WHERE email = '{$email}' AND senha = '{$senha_hash}' LIMIT 1";
        $resultado = $conexao->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            $_SESSION['usuario_id']    = $usuario['id'];
            $_SESSION['usuario_nome']  = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];

            $conexao->close();
            header('Location: ../view/home.php');
            exit;
        } else {
            echo "<h4 style='color: red;'>Email ou senha incorretos.</h4>";
        }

        $conexao->close();
        exit;
    }

    // Fluxo de cadastro 
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $termos = $_POST['termos'];


    $erro = false;

    // Verificando se todos os campos estão devidamente preenchidos
    if(empty($nome) || empty($email) || empty($senha)) {
        echo "<h4 style='color: red;'> Por favor, preencha todos os campos do formulário.</h4>";
        $erro = true;    
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        //Validando o formato do email
        echo "<h4 style='color: red;'>E-mail inválido.</h4>";
        $erro = true;
    } 

    if(strlen($senha) < 6){

        //Validando  tamanho da senha
        echo "<h4 style='color: red;'> A senha deve conter no mínimo 6 caracteres.</h4>";
       $erro = true; 
    } 

    if(!$erro) {

        //Criptografando a senha
        $senha_hash = hash('sha512', $senha);

        $stmt = $conexao_sistema->prepare(
            "INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $nome, $email, $senha_hash);

        if ($stmt->execute()) {
            $_SESSION['sucesso_cadastro'] = 'Cadastro realizado com sucesso! Faça login para continuar.';
            $stmt->close();
            $conexao_sistema->close();
            if (isset($conexao_aplicacao)) {
                $conexao_aplicacao->close();
            }
            header('Location: /projeto/view/login.php');
            exit;
        } else {
            echo "Erro ao inserir: " . $stmt->error;
        }

        $stmt->close();
    }

    $conexao_sistema->close();
    if (isset($conexao_aplicacao)) {
        $conexao_aplicacao->close();
    }
?>