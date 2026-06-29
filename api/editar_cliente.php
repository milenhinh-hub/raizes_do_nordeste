<?php

header("Content-Type: application/json");

include("conexao.php");

$dados = json_decode(file_get_contents("php://input"), true);

if(!$dados){
    echo json_encode([
        "mensagem" => "Nenhum dado recebido"
    ]);
    exit;
}

$id = $dados["id"];
$nome = $dados["nome"];
$email = $dados["email"];
$senha = $dados["senha"];

$sql = "UPDATE usuarios SET
nome = '$nome',
email = '$email',
senha = '$senha'
WHERE id = '$id'";

if($conn->query($sql) === TRUE){

    echo json_encode([
        "mensagem" => "Cliente atualizado com sucesso"
    ]);

}else{

    echo json_encode([
        "mensagem" => "Erro ao atualizar cliente"
    ]);

}

$conn->close();

?>