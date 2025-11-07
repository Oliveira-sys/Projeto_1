<?php

require_once "conexao.php";

$id = $_GET['id'];

$sql = "SELECT * FROM contatos WHERE id = '$id'";
$selecionar = mysqli_query($conexao, $sql);

if($dados = mysqli_fetch_array($selecionar)){
    $id = $dados['id'];
    $email = $dados['email'];
    $nome = $dados['nome'];
    $mensagem = $dados['mensagem'];
}

?>

<h1>Alteração de Contatos</h1>
<form action="editar-contato.php" method="post">
    <input type="hidden" name="id" value="<?=$id?>">
    <label>Email</label>
    <input type="text" name="email" value="<?=$email?>"><br>
    <label>Nome</label>
    <input type="text" name="nome" value="<?=$nome?>"><br>
    <label>Mensagem</label>
    <input type="text" name="mensagem" value="<?=$mensagem?>"><br>

    <input type="submit" value="Alterar">
</form>