<?php
if (isset($_POST['validacao'])){
    $user = filter_input(type: INPUT_POST, var_name: 'usuario');
    $password = filter_input(type: INPUT_POST, var_name: 'senha');
    $senha = 'DEVISATE';
    $prof = 'PROFESSOR';
    $cordenador = 'CORDENADOR';
    
    if($user <> 'PROFESSOR' or 'CORDENADOR'){
        echo 'Erro: nome de usuario incorreto!';
    }
}
?>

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
        <input type="hidden" name="validacao">
        <input type="submit" value="Enviar">
    </form>
</body>
</html>