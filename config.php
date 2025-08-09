<?php
$db_servidor = "localhost";
$db_usuario = "root";
$db_senha = "";
$db_NomeDb = "db_clientes";

$conexao = new mysqli($db_servidor, $db_usuario, $db_senha, $db_NomeDb);
if($conexao -> connect_errno){
    echo "Erro"; 
} else{
    echo"Parabens! Você agora está inscrito para raceber novidades e conteúdos exclusivos!";
}

?>