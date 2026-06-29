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

if(empty($id)){

    echo json_encode([
        "mensagem" => "ID do pedido não informado"
    ]);

    exit;
}

/* Exclui os itens do pedido */
$conn->query("DELETE FROM itens_pedido WHERE pedido_id = '$id'");

/* Exclui o pagamento do pedido */
$conn->query("DELETE FROM pagamentos WHERE pedido_id = '$id'");

/* Exclui o pedido */
$sql = "DELETE FROM pedidos WHERE id = '$id'";

if($conn->query($sql) === TRUE){

    echo json_encode([
        "mensagem" => "Pedido deletado com sucesso"
    ]);

}else{

    echo json_encode([
        "mensagem" => "Erro ao deletar pedido"
    ]);

}

$conn->close();

?>