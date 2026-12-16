<?php

/*
    Objetivo: desenvolver um programa capaz de armazenar, adicionar, atualizar, 
    remover e listar produtos, além de apresentar um relatório de estoque.
*/

// 1. Criar o array multidimensional com os três produtos iniciais.

$produtos = [
    [
        "id" => 1,
        "nome" => "Mouse Gamer",
        "descricao" => "modelo com fio e pegada ergonômica",
        "preco" => 120.0,
        "quantidade" => 15
    ],

    [
        "id" => 2,
        "nome" => "Teclado Mecânico",
        "descricao" => null,
        "preco" => 250.0,
        "quantidade" => 10
    ],

    [
        "id" => 3,
        "nome" => "Monitor",
        "descricao" => "Full HD 100Hz IPS",
        "preco" => 900.0,
        "quantidade" => 5
    ],
];

// 2. Adicionar um quarto produto: Headset, ID 4, preço R$ 150,00 e quantidade 8.

$produtos[] = [
    "id" => 4,
    "nome" => "Headset",
    "descricao" => null,
    "preco" => 150.00,
    "quantidade" => 8
];

// 3. Alterar o preço do Mouse Gamer para R$ 110,00.

$produtos[0]["preco"] = 110.0;

// 4. Simular a venda de 2 teclados, atualizando sua quantidade.

$produtos[1]["quantidade"] -= 2;

// 5. Remover o Monitor do array utilizando unset().

unset($produtos[2]);

// 6. Reorganizar os índices utilizando array_values().

$produtos = array_values($produtos);

// 8. Utilizar ?? para apresentar descrições nulas como "Sem descrição".

// O operador "&" pega diretamente a referência original do array

foreach ($produtos as &$produto) {
    $produto["descricao"] = $produto["descricao"] ?? "Sem descrição";
}

unset($produto);

// 7. Listar todos os produtos utilizando foreach.

echo "===== PRODUTOS CADASTRADOS ====";

foreach ($produtos as $produto) {
    echo PHP_EOL . "ID: {$produto["id"]}" . PHP_EOL;
    echo "Nome: {$produto["nome"]}" . PHP_EOL;
    echo "Descrição: {$produto["descricao"]}" . PHP_EOL;
    echo "Preço: R$ " . number_format($produto["preco"], 2, ",", ".") . PHP_EOL;
    echo "Quantidade: {$produto["quantidade"]}" . PHP_EOL;
    echo "Valor em estoque: R$ " .  number_format(($produto["preco"] * $produto["quantidade"]), 2, ",", ".") . PHP_EOL;

    echo PHP_EOL . "---------------------" . PHP_EOL;
}



// 9. Calcular o valor total em estoque de cada produto.

// Realizado no passo 7

// 10. Calcular o número de produtos cadastrados utilizando count().

$totalProdutos = count($produtos);

// 11. Calcular a quantidade total de unidades utilizando array_sum() e array_column().

$totalEstoque = array_sum(
    array_column($produtos, "quantidade")
);

// 12. Calcular o valor financeiro total de todo o estoque.

$valorFinanceiroTotal = 0;

foreach ($produtos as $produto) {
    $valorFinanceiroTotal += $produto["preco"] * $produto["quantidade"];
}

echo PHP_EOL . "===== RELATÓRIO DE ESTOQUE =====" . PHP_EOL;

echo PHP_EOL . "Produtos cadastrados: {$totalProdutos}" . PHP_EOL;
echo "Total de unidades: {$totalEstoque}" . PHP_EOL;
echo "Valor total do estoque: R$ " . number_format($valorFinanceiroTotal, 2, ",", ".") . PHP_EOL;
