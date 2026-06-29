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

$carrinho = $dados["carrinho"];
$total = $dados["total"];

if(empty($carrinho)){
    echo json_encode([
        "mensagem" => "Carrinho vazio"
    ]);
    exit;
}

$sql = "INSERT INTO pedidos
(canalPedido, status, valor_total)
VALUES
('SITE', 'RECEBIDO', '$total')";

if($conn->query($sql) === TRUE){

    $pedidoId = $conn->insert_id;

    foreach($carrinho as $item){

        $nome = $item["nome"];
        $preco = $item["preco"];
        $quantidade = $item["quantidade"];

        $sqlItem = "INSERT INTO itens_pedido
        (pedido_id, produto_nome, quantidade, preco)
        VALUES
        ('$pedidoId', '$nome', '$quantidade', '$preco')";

        $conn->query($sqlItem);
    }

    $codigo = "PIX" . rand(1000,9999);

    $sqlPagamento = "INSERT INTO pagamentos
    (pedido_id, forma_pagamento, status, codigo_transacao)
    VALUES
    ('$pedidoId', 'PIX', 'APROVADO', '$codigo')";

    $conn->query($sqlPagamento);

    echo json_encode([
        "mensagem" => "Pedido realizado com sucesso",
        "pedido_id" => $pedidoId,
        "valor_total" => $total,
        "pagamento" => [
            "forma_pagamento" => "PIX",
            "status" => "APROVADO",
            "codigo_transacao" => $codigo
        ]
    ]);

}else{

    echo json_encode([
        "mensagem" => "Erro ao salvar pedido"
    ]);
}

$conn->close();

?>