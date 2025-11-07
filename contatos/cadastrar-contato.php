<?php

require_once "conexao.php";

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $email = $_REQUEST['email'];    
    $nome = $_REQUEST['nome'];
    $mensagem = $_REQUEST['mensagem'];


    $sql = "INSERT INTO contatos (email, nome, mensagem) VALUES ('$email', '$nome', '$mensagem')";
    $insert = mysqli_query($conexao, $sql);

    if($insert){
        echo "<h2>Cadastrado com sucesso<h2><hr>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="../?pg=faleconosco.php">Voltar</a><br/>
    <a href="listar-contato.php">listar</a>

</body>
</html>