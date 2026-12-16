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


