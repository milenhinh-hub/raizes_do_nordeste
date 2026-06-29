<?php

header("Content-Type: application/json");

include("conexao.php");

$sql = "SELECT id, nome, email FROM usuarios ORDER BY id DESC";

$resultado = $conn->query($sql);

$clientes = [];

while($linha = $resultado->fetch_assoc()){
    $clientes[] = $linha;
}

echo json_encode($clientes);

$conn->close();

?>