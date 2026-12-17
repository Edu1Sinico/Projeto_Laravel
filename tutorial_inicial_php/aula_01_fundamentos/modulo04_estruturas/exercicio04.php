<?php

// Lista original dos produtos 

$produtos = [
    ["id" => 1, "nome" => "Mouse Gamer", "preco" => 120.0, "quantidade" => 15],
    ["id" => 2, "nome" => "Teclado Mecânico", "preco" => 250.0, "quantidade" => 3],
    ["id" => 3, "nome" => "Monitor", "preco" => 900.0, "quantidade" => 0],
    ["id" => 4, "nome" => "Headset", "preco" => 150.0, "quantidade" => 8],
    ["id" => 5, "nome" => "Webcam", "preco" => 180.0, "quantidade" => 2]
];

// Variáveis

$idProduto = 3;
$quantidadeComprada = 3;
$valorTotal = 0;
$qtdeProdIndisponivel = 0;
$qtdeProdBaixoEstoque = 0;
$qtdeProdDisponivel = 0;
$produtosDisponiveis = [];
$indiceDisponiveis = 0;
$mensagemA = "";
$mensagemB = "";
$vendaSucedida = false;
$produtoEncontrado = null;

// Parte A - Pesquisa e venda de produtos

foreach ($produtos as $indice => $produto) {
    if ($produto["id"] === $idProduto) {
        if ($quantidadeComprada > 0) {
            if ($produto["quantidade"] >= $quantidadeComprada) {
                $valorTotal = $produto["preco"] * $quantidadeComprada;
                $produtos[$indice]["quantidade"] -= $quantidadeComprada;
                $vendaSucedida = true;
            } else {
                $mensagemA = "Estoque insuficiente.";
            }
        } else {
            $mensagemA = "Quantidade inválida.";
        }
        $produtoEncontrado = $produtos[$indice];
        break;
    }
}

echo "===== PROCESSAMENTO DA VENDA =====" . PHP_EOL;

if ($produtoEncontrado !== null) {
    echo "Produto: {$produtoEncontrado["nome"]}" . PHP_EOL;
    echo "Preço unitário: R$ " . number_format($produtoEncontrado["preco"], 2, ",", ".") . PHP_EOL;
    echo "Quantidade comprada: {$quantidadeComprada}" . PHP_EOL;
    echo "Valor total: R$ " . number_format($valorTotal, 2, ",", ".") . PHP_EOL;
    echo "Estoque restante: {$produtoEncontrado["quantidade"]}" . PHP_EOL;
} else {
    $mensagemA = "Produto não encontrado.";
}

$statusA = $vendaSucedida ? "Venda realizada com sucesso!" : "Erro ao realizar a venda: {$mensagemA}";

echo PHP_EOL . $statusA . PHP_EOL;

// Parte B - Classificação e relatório de estoque

echo PHP_EOL . "===== RELATÓRIO DE ESTOQUE =====" . PHP_EOL;

foreach ($produtos as $produto) {
    $mensagemB = match (true) {
        $produto["quantidade"] === 0 => "Indisponível",
        $produto["quantidade"] <= 5 => "Estoque baixo",
        $produto["quantidade"] > 5 => "Disponível",
        default => "Valor inválido"
    };

    if ($mensagemB === "Indisponível")
        $qtdeProdIndisponivel++;

    if ($mensagemB === "Estoque baixo") {
        $qtdeProdBaixoEstoque++;
        $produtosDisponiveis[] = $produto["nome"];
    }


    if ($mensagemB === "Disponível") {
        $qtdeProdDisponivel++;
        $produtosDisponiveis[] = $produto["nome"];
    }

    echo $produto["nome"] . "\n" . "Estoque: {$produto["quantidade"]}\n" . "Status: {$mensagemB}\n\n";
}

echo "===== PRODUTOS DISPONÍVEIS PARA VENDA =====" . PHP_EOL;

while ($indiceDisponiveis <= count($produtosDisponiveis)-1) {
    echo $produtosDisponiveis[$indiceDisponiveis] . PHP_EOL;
    $indiceDisponiveis++;
}

echo PHP_EOL . "===== RESUMO =====" . PHP_EOL;

echo "Estoque normal: {$qtdeProdDisponivel}" . PHP_EOL;
echo "Estoque baixo: {$qtdeProdBaixoEstoque}" . PHP_EOL;
echo "Indisponíveis: {$qtdeProdIndisponivel}" . PHP_EOL;
echo "Total de produtos: " . count($produtos) . PHP_EOL;
