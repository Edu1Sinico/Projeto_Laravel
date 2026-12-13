<?php

/*
    Objetivo: criar um programa PHP que apresente as informações de 
    um produto e calcule o valor total disponível em estoque.
*/

// Informações do Produto

$nomeProduto = "Garrafa";
$descProduto = "Garrafa Térmica de Alumínio";
$precoProduto = 50.00;
$qtdeProduto = 25;

// Calcular o valor total do estoque.

$valorTotal = $precoProduto * $qtdeProduto;

// Exibir todas as informações utilizando echo.

echo PHP_EOL . "===== INFORMAÇÕES DO PRODUTO =====" . PHP_EOL;
echo "Nome do produto: " . $nomeProduto . PHP_EOL;
echo "Descrição do produto: " . $descProduto . PHP_EOL;
echo "Preço Unitário do produto: R$" . number_format($precoProduto, 2, ".", "") . PHP_EOL;
echo "Quantidade em Estoque do produto: " . $qtdeProduto . PHP_EOL;
echo PHP_EOL . "Valor total em estoque: R$" . number_format($valorTotal, 2, ".", "") . PHP_EOL;

// Utilizar var_dump() para verificar os tipos do preço e da quantidade.

echo PHP_EOL . "===== TIPOS DE VARIÁVEIS =====" . PHP_EOL;

echo "Tipo do preço: ";
var_dump($precoProduto);

echo "Tipo da quantidade: ";
var_dump($qtdeProduto);

echo PHP_EOL;
