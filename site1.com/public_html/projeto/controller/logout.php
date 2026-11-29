<?php

    session_start();
    session_unset();
    session_destroy();

    // Redirecionando para a tela de login
    header('Location: ../view/login.php');
    exit;

?>