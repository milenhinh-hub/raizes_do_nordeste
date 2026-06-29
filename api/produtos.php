<?php

header("Content-Type: application/json");

include("conexao.php");

$sql = "SELECT id, nome, preco, estoque FROM produtos ORDER BY id DESC";

$resultado = $conn->query($sql);

$produtos = [];

while($linha = $resultado->fetch_assoc()){
    $produtos[] = $linha;
}

echo json_encode($produtos);

$conn->close();

?>