<?php  

$host = "localhost";
$usuario = "root";
$senha = "mysql123";
$banco = "siscad";

$doar = mysqli_connect($host, $usuario, $senha, $banco);

if(!$doar){
    die("Erro na conexão: " .mysqli_connect_error());
}else{
    echo "...";
}