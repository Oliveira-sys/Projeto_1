<?php

require_once "conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM contatos WHERE id = '$id'";
$deletar = mysqli_query($conexao,$sql);

if($deletar){
    echo "Deletado com sucesso!";
}
else{
    echo "Erro ao deletar";
}
echo "<hr>";
echo "<a href='listar-contato.php'>Voltar</a>";