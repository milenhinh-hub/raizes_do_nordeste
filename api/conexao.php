<?php

$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "sabor_caseiro";

$conn = new mysqli($host, $usuario, $senha, $banco);

if($conn->connect_error){
    die("Erro de conexão.");
}

$conn->set_charset("utf8");

?>