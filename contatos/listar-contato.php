<?php
require_once "conexao.php";

$sql = "SELECT * FROM contatos";
$listar = mysqli_query($conexao, $sql);


echo "<h1>Lista de contatos</h1>";
echo "<hr>";

if(mysqli_num_rows($listar) > 0){
    while ($dados = mysqli_fetch_array($listar)){
        echo " | ID : ". $dados['id'];
        echo " | Email : ". $dados['email'];
        echo " | Nome : ". $dados['nome'];
        echo " | Mensagem : ". $dados['mensagem']. "<br/>";
        echo " | <a href='alterar-contato.php?id=$dados[id]'>Editar</a>";
        echo " | <a href='excluir-contato.php?id=$dados[id]'>Deletar</a>";
        echo "<hr>";
    }
}
else{
    echo"Nenhum cadastro feito";
}

mysqli_close($conexao);

?>