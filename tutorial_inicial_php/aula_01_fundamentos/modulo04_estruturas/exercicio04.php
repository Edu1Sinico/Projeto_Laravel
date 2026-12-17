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

$idProduto = 4;
$quantidadeComprada = 3;
$valorTotal = 0;
$totalIndisponiveis = 0;
$totalEstoqueBaixo = 0;
$totalEstoqueNormal = 0;
$mensagemErro = "";
$statusEstoque = "";
$vendaRealizada = false;
$produtoEncontrado = null;

// Parte A - Pesquisa e venda de produtos

foreach ($produtos as $indice => $produto) {

    // Caso o ID encontrado for diferente do ID de busca, ele continua a busca.
    if ($produto["id"] !== $idProduto) {
        continue;
    }

    // Verifica se a quantidade é menor ou igual à zero
    if ($quantidadeComprada <= 0) {
        $mensagemErro = "Quantidade inválida.";
        // Verifica se a quantidade solicitada é mairo que a quantidade disponível em estoque
    } elseif ($produto["quantidade"] < $quantidadeComprada) {
        $mensagemErro = "Estoque insuficiente.";
    } else {
        $valorTotal = $produto["preco"] * $quantidadeComprada;
        $produtos[$indice]["quantidade"] -= $quantidadeComprada;
        $vendaRealizada = true;
    }

    $produtoEncontrado = $produtos[$indice];
    break;
}

echo "===== PROCESSAMENTO DA VENDA =====" . PHP_EOL;

if ($produtoEncontrado === null) {
    $mensagemErro = "Produto não encontrado.";
}

if ($vendaRealizada) {
    echo "Produto: {$produtoEncontrado["nome"]}" . PHP_EOL;
    echo "Preço unitário: R$ " . number_format($produtoEncontrado["preco"], 2, ",", ".") . PHP_EOL;
    echo "Quantidade comprada: {$quantidadeComprada}" . PHP_EOL;
    echo "Valor total: R$ " . number_format($valorTotal, 2, ",", ".") . PHP_EOL;
    echo "Estoque restante: {$produtoEncontrado["quantidade"]}" . PHP_EOL;

    echo PHP_EOL . "Venda realizada com sucesso!" . PHP_EOL;
} else {
    echo PHP_EOL . "Erro ao realizar a venda: {$mensagemErro}" . PHP_EOL;
}

// Parte B - Classificação e relatório de estoque

echo PHP_EOL . "===== RELATÓRIO DE ESTOQUE =====" . PHP_EOL;

foreach ($produtos as $produto) {
    $statusEstoque = match (true) {
        $produto["quantidade"] < 0 => "Valor inválido",
        $produto["quantidade"] === 0 => "Indisponível",
        $produto["quantidade"] <= 5 => "Estoque baixo",
        default => "Disponível"
    };

    if ($statusEstoque === "Indisponível") {
        $totalIndisponiveis++;
    } elseif ($statusEstoque === "Estoque baixo") {
        $totalEstoqueBaixo++;
    } elseif ($statusEstoque === "Disponível") {
        $totalEstoqueNormal++;
    }

    echo $produto["nome"] . "\n" . "Estoque: {$produto["quantidade"]}\n" . "Status: {$statusEstoque}\n\n";
}

echo "===== PRODUTOS DISPONÍVEIS PARA VENDA =====" . PHP_EOL;

foreach ($produtos as $produto) {

    if ($produto["quantidade"] <= 0) {
        continue;
    }

    echo $produto["nome"] . PHP_EOL;
}

echo PHP_EOL . "===== RESUMO =====" . PHP_EOL;

echo "Estoque normal: {$totalEstoqueNormal}" . PHP_EOL;
echo "Estoque baixo: {$totalEstoqueBaixo}" . PHP_EOL;
echo "Indisponíveis: {$totalIndisponiveis}" . PHP_EOL;
echo "Total de produtos: " . count($produtos) . PHP_EOL;
