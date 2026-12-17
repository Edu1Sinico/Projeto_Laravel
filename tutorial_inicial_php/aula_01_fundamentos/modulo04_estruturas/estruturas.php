<?php

// 1. Estruturas condicionais

// 1.1. if, elseif e else
$quantidade = 3;

if ($quantidade === 0) {
    echo "Produto indisponível";
} elseif ($quantidade <= 5) {
    echo "Estoque baixo";
} else {
    echo "Produto disponível";
}

// 1.2. Operador ternário

$quantidade = 10;

$status = $quantidade > 0  ? "Disponível" : "Indisponível";

echo $status;

// 1.3. Switch

$status = "pendente";

switch ($status) {

    case "pendente":
        echo "Aguardando confirmação";
        break;

    case "aprovado":
        echo "Pedido aprovado";
        break;

    case "cancelado":
        echo "Pedido cancelado";
        break;

    default:
        echo "Status desconhecido";
        break;
}

// =======================================================================================================

// 2. Expressão match - alternativa para estrutura switch.

$status = "pendente";

$mensagem = match ($status) {
    "Pendente" => "Aguardando confirmação",
    "aprovado" => "Pedido aprovado",
    "cancelado" => "Pedido cancelado",
    default => "Status desconhecido"
};

echo $mensagem;

// Também podemos associar múltiplos valores ao mesmo resultado:

$status = "enviado";

$mensagem = match ($status) {
    "pendente" => "Aguardando confirmação",
    "aprovado", "enviado" => "Pedido em andamento",
    "cancelado" => "Pedido cancelado",
    default => "Status desconhecido"
};

// 2.1. Utilizando match com condições

$quantidade = 3;

$status = match (true) {
    $quantidade === 0 => "Indisponível",
    $quantidade <= 5 => "Estoque baixo",
    default => "Disponível"
};

echo $status;

// =======================================================================================================

// 3. Estruturas de repetição

// 3.1. for

for ($i = 0; $i < 5; $i++) {
    echo $i . PHP_EOL;
}

// Também podemos percorrer arrays indexados

$produtos = ["Mouse", "Teclado", "Monitor"];

for ($i = 0; $i < count($produtos); $i++) {
    echo $produtos[$i] . PHP_EOL;
}

// 3.2. while

$quantidade = 5;

while ($quantidade > 0) {

    echo "Unidades restantes: {$quantidade}" . PHP_EOL;

    $quantidade--;
}

// 3.3. do while

$tentativas = 0;

do {
    echo "Executando operação..." . PHP_EOL;

    $tentativas++;
} while ($tentativas < 3);

// 3.4. foreach

foreach ($produtos as $indice => $produto) {
    echo "índice {$indice}" . PHP_EOL;
    echo "Produto: `{$produto}" . PHP_EOL;
}

// =======================================================================================================

// 4. Controle de fluxo - break e continue

// 4.1. break - interrompe a estrutura de repetição

$numeros = [10, 20, 30, 40, 50];

foreach ($numeros as $numero) {
    if ($numero === 30) {
        break;
    }

    echo $numero . PHP_EOL;
}

// Resultado: 10 20

// 4.2. Continue - interrompe somente a iteração atual, prosseguindo para a próxima

$numeros = [10, 20, 30, 40, 50];

foreach ($numeros as $numero) {
    if ($numero === 30) {
        continue;
    }

    echo $numero . PHP_EOL;
}

// Resultado: 10 20 40 50

// =======================================================================================================

// 5. Aplicação prática - Pesquisando um produto pelo ID

// Exemplo: 
$produtos = [
    ["id" => 1, "nome" => "Mouse", "quantidade" => 15],
    ["id" => 4, "nome" => "Headset", "quantidade" => 8],
    ["id" => 7, "nome" => "Monitor", "quantidade" => 5]
];

// Podemos pesquisar um produto utilizando foreach, if e break

$idBusca = 4;

$produtoEncontrado = null;

foreach ($produtos as $produto) {
    if ($produto["id"] === $idBusca) {
        $produtoEncontrado = $produto;
        break;
    }
}

if ($produtoEncontrado !== null) {
    echo "Produto encontrado: {$produtoEncontrado['nome']}";
} else {
    echo "Produto não encontrado.";
}

// 5.1. Atualizando um produto pelo ID

$idBusca = 4;

foreach ($produtos as $indice => $produto) {
    if ($produto["id"] === $idBusca) {
        $produtos[$indice]["quantidade"] -= 2;
        break;
    }
}
