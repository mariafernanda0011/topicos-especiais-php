<?php

    include __DIR__ . '/../banco/conexao.php';

    $nome = "Maria";
    $email = "maria@aluno.ifnmg.edu.br";
    $senha = "123456";

    $sql = "INSERT INTO usuario (nome, email, senha) VALUES ('{$nome}', '{$email}', '{$senha}')";

    if ($conexao->query($sql) === TRUE){
        echo "Registro inserido com sucesso!";
    } else {
        echo "Erro ao inserir: ". $conexao->error;
    }

    $conexao->close();

?>