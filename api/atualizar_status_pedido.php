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
$status = $dados["status"];

if(empty($id) || empty($status)){

    echo json_encode([
        "mensagem" => "ID ou status não informado"
    ]);

    exit;
}

$sql = "UPDATE pedidos SET
status = '$status'
WHERE id = '$id'";

if($conn->query($sql) === TRUE){

    echo json_encode([
        "mensagem" => "Status do pedido atualizado com sucesso"
    ]);

}else{

    echo json_encode([
        "mensagem" => "Erro ao atualizar status do pedido"
    ]);

}

$conn->close();

?>