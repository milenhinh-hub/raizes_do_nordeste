<?php

header("Content-Type: application/json");

echo json_encode([

    "status"=>"APROVADO",

    "codigo"=>"PIX".rand(1000,9999)

]);

?>