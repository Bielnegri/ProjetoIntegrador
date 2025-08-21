<?php 
    $host= "localhost";
    $user = "root";
    $pass = "";
    $banco = "bancoPI";

    $conexao = @mysqli_connect($host,$user,$pass,$banco)
    or die("Problemas com a conexão do banco de dados");
?>
