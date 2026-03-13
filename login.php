<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Exercicio de Login com PHP do Arnaldo</title>

</head>

<body>

    <form method="post">

        <label for="user">Digite o usuário</label>

        <input type="text" name="usuario">

        <label for="password">Digite a senha</label>

        <input type="password" name="senha">

        <input type="submit" value="Enviar">

    </form>

</body>

</html>

<?php

date_default_timezone_set("America/Sao_Paulo");

$data = date('H:i:s');

$dia = date("d/m/Y");

if (isset($_POST['usuario']) && isset($_POST['senha'])) {

    $user = $_POST['usuario'];

    $password = $_POST['senha'];

    if (empty($user) && empty($password)) {

        echo 'Erro: Os campos estão vazios!';
    } elseif (empty($user)) {

        echo 'Erro: Campo do usuário vazio!';
    } elseif (empty($password)) {

        echo 'Erro: Campo da senha vazio!';
    } elseif (strlen($user) < 4 || strlen($user) > 15) {

        echo 'Erro: o nome de usuário deve ter entre 4 e 15 caracteres.';
    } elseif (strlen($password) < 4 || strlen($password) > 15) {

        echo 'Erro: a senha deve ter entre 4 e 15 caracteres.';
    } elseif ($user != 'PROFESSOR' && $user != 'CORDENADOR' && $password != 'DEVISATE') {

        echo 'Erro: nome de usuário e senha inválidos.';
    } elseif ($user != 'PROFESSOR' && $user != 'CORDENADOR') {

        echo 'Erro: nome de usuário inválido.';
    } elseif ($password != 'DEVISATE') {

        echo 'Erro: senha incorreta.';
    } elseif ($user = 'PROFESSOR' || $user = 'CORDENADOR' && $password = 'DEVISATE') {

        echo 'Bem-vindo, ' . $user . '! Você realizou acesso às ' . $data . " no dia " . $dia;
    }
}

?>