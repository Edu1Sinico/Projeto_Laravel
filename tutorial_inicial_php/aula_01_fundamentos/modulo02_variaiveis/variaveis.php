<?php

// 1 - O PHP possui uma Tipagem dinâmica

$valor = 100;
var_dump($valor); // int(100)

$valor = "Produto";
var_dump($valor); // string(7) "Produto"

$valor = true;
var_dump($valor); // bool(true)

// ========================================================================================

// 2 - Conversão de valores (Casting)

$valor = "150";

var_dump($valor); // string(3) "150"

$valorConvertido = (int) $valor;

var_dump($valorConvertido); // int(150)

// ========================================================================================

// 3 - Aspas simples e duplas

// Aspas simples - As variáveis não são interpoladas.

$nome = "Eduardo";

echo 'Olá, $nome!'; // Olá, $nome!

// Aspas duplas - As variáveis são interpretadas dentro da string.

echo "Olá, $nome!"; // Olá, Eduardo!

// Também podemos delimitar a variável utilizando chaves {}:

$nomeProduto = "Garrafa";

echo "O produto {$nomeProduto} foi cadastrado!";

// ========================================================================================

// 4 - Constantes

// Existem duas formas principais para declarar valores que não serão alterados:

// 1. Utilizando "const":

const NOME_SISTEMA = "Mini E-commerce";
const ESTOQUE_MINIMO = 5;

echo NOME_SISTEMA;

// 2. Utilizando "define()";

define("NOME_SISTEMA2", "Mini E-Commerce");
define("ESTOQUE_MINIMO2", 5);

echo NOME_SISTEMA2;

// ========================================================================================

/* 5 - Operadores

5.1 Operadores:
+ Adição
- Subtração
* Multiplicação
/ Divisão
% Resto da divisão
** Potenciação

*/

// 5.2 Operadores de atribuição

$quantidade = 10;

$quantidade += 5; // 15
$quantidade -= 3; // 12
$quantidade *= 2; // 24
$quantidade /= 2; // 12

// O PHP também possuí um operador de atribuição para concatenação de strings:

$mensagem = "Produto cadastrado.";

$mensagem .= " Operação realizada com sucesso.";

echo $mensagem; // Produto cadastrado. Operação realizada com sucesso.

/* 5.3. Operadores de comparação

== Igualdade de valores, permitindo coerção de tipos
=== Igualdade de valor e tipo
!= 	Valores diferentes
!== Valor ou tipo diferente
> Maior
< Menor
>= Maior ou igual
<= Menor ou igual

*/

// Exemplo:

$valor1 = 10;
$valor2 = "10";

var_dump($valor1 == $valor2); // bool(true)
var_dump($valor1 === $valor2); // bool(false)

/* 5.4 Operadores Lógicos

&& E (AND)
|| OU (OR)
! Negação (NOT)
and E, com precedência diferente de &&
or OU, com precedência diferente de ||

*/

// ========================================================================================

// 6. Valores nulos, isset() e empty()

// 6.1. Valor nulo - null

$descricaoProduto = null;
var_dump($descricaoProduto); // NULL

// 6.2. isset() - Verifica se uma variável existe e possui um valor diferente de null.

$nome = "Garrafa";
$descricao = null;

var_dump(isset($nome)); // bool(true)
var_dump(isset($descricao)); // bool(false)
var_dump(isset($categoria)); // bool(false)

// 6.3. empty() - Verifica se uma variável não existe ou possui um valor considerado vazio pelo PHP.

$nome = "";
$quantidade = 0;

var_dump(empty($nome)); // bool(true)
var_dump(empty($quantidade)); // bool(true)

// ========================================================================================

// 7. Operador de coalescência nula (??)
// Esse operador permite definir um valor padrão caso uma variável não exista ou seja nula.

$descricaoProduto = null;

$descricao = $descricaoProduto ?? "Sem descrição";

echo $descricao; // Sem descrição
