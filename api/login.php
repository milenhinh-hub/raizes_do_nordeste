<?php

header("Content-Type: application/json");

include("conexao.php");

$dados = json_decode(file_get_contents("php://input"), true);

$email = $dados["email"];
$senha = $dados["senha"];

$sql = "SELECT * FROM usuarios
WHERE email='$email'
AND senha='$senha'";

$resultado = $conn->query($sql);

if($resultado->num_rows > 0){

    echo json_encode([
        "sucesso"=>true,
        "mensagem"=>"Login realizado"
    ]);

}else{

    echo json_encode([
        "sucesso"=>false,
        "mensagem"=>"Email ou senha inválidos"
    ]);

}

?>