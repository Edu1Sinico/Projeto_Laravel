<?php

/*
    Objetivo: desenvolver um programa que simule uma venda de produtos, 
    aplicando descontos, conversões de tipos, constantes e valores padrões.
*/

// Informações do Produto

$nomeProduto = "Mouse Gamer";
$descProduto = null;
$precoProduto = "120.00";
$qtdeComprada = "3";
$qtdeProduto = 15;
const DESCONTO_PERCENTUAL = 10;

// Conversão de Tipos

$precoProduto = (float) $precoProduto;
$qtdeComprada = (int) $qtdeComprada;

// Mantendo uma descrição padrão

$descPreenchida = $descProduto ?? "Sem descrição";

// Calculandos os valores

$subtotal = $precoProduto * $qtdeComprada;

$valorDescontado = $subtotal * (DESCONTO_PERCENTUAL / 100);

$valorFinal = $subtotal - $valorDescontado;

$qtdeRestante = $qtdeProduto - $qtdeComprada;

// Comparação de quantidade comprada utilizando "==" e "===":

$comparacaoSimples = $qtdeComprada == "3";
$comparacaoEstrita = $qtdeComprada === "3";


// Exibindo informações:

echo PHP_EOL . "===== INFORMAÇÕES DO PRODUTO =====" . PHP_EOL;

echo "Nome do produto: {$nomeProduto}" . PHP_EOL;
echo "Descrição do produto: {$descPreenchida}" . PHP_EOL;
echo "Preço Unitário do produto: R$ " . number_format($precoProduto, 2, ",", ".") . PHP_EOL;
echo "Quantidade comprada do produto: {$qtdeComprada}" . PHP_EOL;
echo "Quantidade em Estoque do produto: {$qtdeProduto}" . PHP_EOL;

echo PHP_EOL . "===== RESUMO DA COMPRA =====" . PHP_EOL;

echo "Subtotal: R$ " . number_format($subtotal, 2, ",", ".") . PHP_EOL;
echo "Desconto: " . DESCONTO_PERCENTUAL . "%" . PHP_EOL;
echo "Valor do desconto: R$ " . number_format($valorDescontado, 2, ",", ".") . PHP_EOL;
echo "Valor final: R$ " . number_format($valorFinal, 2, ",", ".") . PHP_EOL;
echo "Estoque restante: {$qtdeRestante}" . PHP_EOL;

echo PHP_EOL . "===== VERIFICAÇÕES =====" . PHP_EOL;

echo "Comparação com \"==\": ";
var_dump($comparacaoSimples);

echo "Comparação com \"===\": ";
var_dump($comparacaoEstrita);



echo PHP_EOL . "Descrição original: " . PHP_EOL;

echo "isset(): ";
var_dump(isset($descProduto));

echo "empty(): ";
var_dump(empty($descProduto));
