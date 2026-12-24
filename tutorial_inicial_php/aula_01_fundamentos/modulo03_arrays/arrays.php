<?php

/*

    Existem três tipos de arrays no PHP:

    1. Array indexado
    2. Array associativo
    3. Array multidimensional

    No PHP, também podemos armazenar diferentes tipos de dados dentro de um mesmo array:

    $dados = ["Teste", 52, true, null, 150.50];
*/

// =======================================================================================================

// 1. Arrays indexados - São arrays cujos elementos são identificados por chaves numéricas.

// Existem duas formas de declarar uma array:

$produtos = array("Mouse", "Teclado", "Monitor");

// Ou

$produtos = ["Mouse", "Teclado", "Monitor"]; // Opção moderna e mais comum

// Exibindo os dados:

echo $produtos[0]; // Mouse
echo $produtos[1]; // Teclado
echo $produtos[2]; // Monitor

// Adicionando um elemento (normalmente, utilizamos ele para adicionar apenas um elemento):

$produtos[] = "Headset";
$produtos[] = "Webcam";

print_r($produtos); // Exibi cada elemento da array e seu índice

// Outra foramde adicionar elementos na array:

array_push($produtos, "Microfone", "Lâmpada de Led");

// Alterando elementos:

$produtos[1] = "Teclado Mecânico";

// Removendo elementos - Utilizamos a função "unset()":

unset($produtos[1]);

print_r($produtos);

// Obs.: O PHP não reorganiza automaticamente os índices após a exclusão.

// Caso seja necessário reorganizá-los, podemos utilizar ´"array_values()":

$produtos = array_values($produtos);

// =======================================================================================================

// 2. Arrays associativos - Associação de calores a chaves textuais.

// Declaração:

$produto = [
    "nome" => "Mouse Gamer",
    "descricao" => "Mouse com iluminação RGB",
    "preco" => 120.00,
    "quantidade" => 15
];

// O operador "=>" associa uma chave a um valor

/*

Chave	    Valor	                    Tipo
nome	    Mouse Gamer	                string
descricao	Mouse com iluminação RGB	string
preco	    120.00	                    float
quantidade	15	                        int

*/

// Acessando informações:

echo $produto["nome"];
echo $produto["preco"];
echo $produto["quantidade"];

// Ou

echo "Produto: {$produto['nome']}" . PHP_EOL;
echo "Estoque: {$produto['quantidade']}" . PHP_EOL;

// Adicionando novas informações

$produto["categoria"] = "Periféricos";
$produto["ativo"] = true;

// Atualizando informações:

$produto["preco"] = 110.00;

$produto["quantidade"] -= 3;


// Removendo informações:

unset($produto["descricao"]);

// =======================================================================================================

// 2.1 Verificando a existência de chaves

$produto = [
    "nome" => "Mouse Gamer",
    "descricao" => null,
    "preco" => 120.00,
    "quantidade" => 0
];


// utilizando "isset()":

var_dump(isset($produto["nome"])); // bool(true)
var_dump(isset($produto["descricao"])); // bool(false)
var_dump(isset($produto["categoria"])); // bool(false)

// Utilizando "array_key_exists()" - verifica se a chave existe:

var_dump(array_key_exists("descricao", $produto)); // bool(true)
var_dump(array_key_exists("categoria", $produto)); // bool(false)

// Utilizando o operador "??":

$descricao = $produto["descricao"] ?? "Sem descrição"; // Sem descrição

$categoria = $produto["categoria"] ?? "Sem categoria"; // Sem categoria

// =======================================================================================================

// 3. Arrays multidimensionais - Array contendo outros arrays:

// Declaração:

$produtos = [
    [
        "id" => 1,
        "nome" => "Mouse",
        "preco" => 60.00,
        "quantidade" => 15
    ],
    [
        "id" => 2,
        "nome" => "Teclado",
        "preco" => 120.00,
        "quantidade" => 10
    ],
    [
        "id" => 3,
        "nome" => "Monitor",
        "preco" => 900.00,
        "quantidade" => 5
    ]
];

// Acessanod as informações:

echo $produtos[0]["nome"]; // Mouse

echo $produtos[1]["preco"]; // 120

echo $produtos[2]["quantidade"]; // 5

/* Primeiro acessamos o índice do produto e, posteriormente, a chave correspondente à informação desejada. */

// Adicionando um novo produto:

$produtos[] = [
    "id" => 4,
    "nome" => "Headset",
    "preco" => 150.00,
    "quantidade" => 8
];

// Atualizando o produto:

$produtos[0]["preco"] = 55.00;

$produtos[1]["quantidade"] -= 2;

// Removendo um produto:

unset($produtos[2]);

$produtos = array_values($produtos);

// =======================================================================================================

// 4. Percorrendo arrays com foreach

// Percorrendo uma array indexado:

$categorias = [
    "Periféricos",
    "Hardware",
    "Acessórios"
];

foreach ($categorias as $categoria) {
    echo $categoria . PHP_EOL;
}

/*
Resultado:

Periféricos
Hardware
Acessórios
*/

// Percorrendo chaves e valores

$produto = [
    "nome" => "Mouse",
    "preco" => 60.00,
    "quantidade" => 15
];

foreach ($produto as $chave => $valor) {
    echo "{$chave}: {$valor}" . PHP_EOL;
}

/*
Resultado:

nome: Mouse
preco: 60
quantidade: 15
*/

// Percorrendo arrays multidimensionais - Considerando nosso array de produtos:

foreach ($produtos as $produto) {
    echo "Nome: {$produto['nome']}" . PHP_EOL;
    echo "Preço: {$produto['preco']}" . PHP_EOL;
    echo "Estoque: {$produto['quantidade']}" . PHP_EOL;

    echo PHP_EOL;
}

// =======================================================================================================

// 5. Principais funções nativas para arrays:

/*

Função	                Finalidade

count()	                Contar elementos.
array_push()	        Adicionar elementos ao final.
array_pop()	            Remover o último elemento.
array_shift()	        Remover o primeiro elemento.
array_unshift()	        Adicionar elementos ao início.
array_values()	        Reorganizar os valores com índices numéricos.
array_keys()	        Obter as chaves de um array.
array_key_exists()	    Verificar a existência de uma chave.
in_array()	            Verificar a existência de um valor.
array_sum()	            Somar valores numéricos.
array_column()	        Extrair uma coluna de um array multidimensional.
sort()	Ordenar         valores em ordem crescente, reindexando o array.
rsort()	Ordenar         valores em ordem decrescente, reindexando o array.

*/

// Contando elementos — count():

$produtos = ["Mouse", "Teclado", "Monitor"];

echo count($produtos); // 3

// Verificando valores — in_array():

$categorias = ["Hardware", "Periféricos", "Acessórios"];

var_dump(in_array("Hardware", $categorias, true)); // bool(true)

var_dump(in_array("Software", $categorias, true)); // bool(false)

// Obs.: O terceiro parâmetro, true, determina que a comparação também considere os tipos dos valores.

// Somando valores — array_sum():

$valores = [100, 200, 300];

echo array_sum($valores); // 600

// Extraindo informações — array_column():

$produtos = [
    ["nome" => "Mouse", "quantidade" => 15],
    ["nome" => "Teclado", "quantidade" => 10],
    ["nome" => "Monitor", "quantidade" => 5]
];

// Podemos extrair somente as quantidades:

$quantidades = array_column($produtos, "quantidade");

print_r($quantidades);

/*

Resultado:

Array
(
    [0] => 15
    [1] => 10
    [2] => 5
)

*/

// Também podemos combinar funções:

$totalEstoque = array_sum(
    array_column($produtos, "quantidade")
);

echo $totalEstoque; // 30

