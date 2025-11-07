<?php
require_once "conexao.php";

$id = $_REQUEST['id'];
$email = $_REQUEST['email'];
$nome = $_REQUEST['nome'];
$mensagem = $_REQUEST['mensagem'];

$sql = "UPDATE contatos SET email = '$email', nome = '$nome', mensagem = '$mensagem' WHERE id = '$id'";
$update = mysqli_query($conexao,$sql);

if($update){
    echo "Contato alterado com sucesso";
}
else{
    echo "Erro ao alterar contato";
}

echo "<hr>";
echo "<a href='listar-contato.php'>Voltar</a>";
?>
