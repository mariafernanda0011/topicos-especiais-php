<?php
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";

    $banco_sistema = "mfds_sistema";
    $banco_aplicacao = "mfds_aplicacao";

    $conexao_sistema = new mysqli ($servidor, $usuario, $senha, $banco_sistema);
    if($conexao->connect_error){
        die("Falha na conexão (Sistema): " . $conexao_sistema->connect_error);
    }
    $conexao_sistema->set_charset("utf8mb4");

    $conexao_aplicacao = new mysqli($servidor, $usuario, $senha, $banco_aplicacao);
    if ($conexao_aplicacao->connect_error) {
        die("Falha na conexão (Aplicação): " . $conexao_aplicacao->connect_error);
    }
    $conexao_aplicacao->set_charset("utf8mb4");

    $conexao = $conexao_sistema;

?>