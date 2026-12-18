<?php

declare(strict_types=1);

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

/* 
Funções necessárias:

• buscarProdutoIndice() - Pesquisa por ID
• validarVenda() - Regras de negócio
• realizarVenda() - Processamento da venda
• classificarEstoque() - Disponibilidade
• listarProdutosDisponiveis() - Filtragem de produtos
• gerarRelatorioEstoque() - Contabilização e relatório
*/

// Pesquisar produto pelo ID e retornar seu índice dentro do array
function buscarProdutoIndice(array $produtos, int $id): ?int
{
    foreach ($produtos as $indice => $produto) {
        if ($produto["id"] !== $id) {
            continue;
        } else {
            return $indice;
        }
    }

    return null;
}

// Verificar se a quantidade é válida e se existe estoque suficiente
function validarVenda(array $produtos, int $id, int $quantidade): array
{

    if ($quantidade <= 0) {
        return [
            "sucesso" => false,
            "mensagem" => "Quantidade inválido"
        ];
    }

    foreach ($produtos as $produto) {

        // Verifica se o produto corresponde ao ID informado
        if ($produto["id"] !== $id) {
            continue;
        }

        // Verifica se existe estoque suficiente
        if ($produto["quantidade"] < $quantidade) {
            return [
                "sucesso" => false,
                "mensagem" => "Estoque insuficiente"
            ];
        }
    }

    return [
        "sucesso" => true,
        "mensagem" => "Venda válida"
    ];
}

// Função principal responsável pela venda
function realizarVenda(array &$produtos, int $id, int $quantidade): array
{
    $indiceProduto = buscarProdutoIndice($produtos, $id);
    $validacaoVenda = validarVenda($produtos, $id, $quantidade);

    if (!$validacaoVenda["sucesso"]) {
        return [
            "sucesso" => false,
            "mensagem" => "Erro ao realizar a venda: {$validacaoVenda["mensagem"]}."
        ];
    }

    if ($indiceProduto === null) {
        return [
            "sucesso" => false,
            "mensagem" => "Erro ao realizar a venda: produto não encontrado."
        ];
    }

    $valorTotal = $produtos[$indiceProduto]["preco"] * $quantidade; // calculando o valor total
    $produtos[$indiceProduto]["quantidade"] -= $quantidade; // atualizando a qtde. em estoque

    return [
        "sucesso" => true,
        "mensagem" => "Venda realizada com sucesso!",
        "produto" => $produtos[$indiceProduto]["nome"],
        "precoUnitario" => $produtos[$indiceProduto]["preco"],
        "quantidadeComprada" => $quantidade,
        "valorTotal" =>  $valorTotal,
        "estoqueRestante" => $produtos[$indiceProduto]["quantidade"]
    ];
}

// Função para classificação do estoque
function classificarEstoque(int $quantidade): string
{
    return match (true) {
        $quantidade < 0 => "Valor inválido",
        $quantidade === 0 => "Indisponível",
        $quantidade <= 5 => "Estoque baixo",
        default => "Disponível"
    };
}

// Função para retornar uma array contendo apenas os produtos disponíveis
function listarProdutosDisponiveis(array $produtos): array
{
    $produtosDisponiveis = [];

    foreach ($produtos as $produto) {

        if ($produto["quantidade"] <= 0) {
            continue;
        }

        $produtosDisponiveis[] = $produto["nome"];
    }

    return $produtosDisponiveis;
}

// Função para gerar um relatório de estoque
function gerarRelatorioEstoque(array $produtos): array
{
    $totalDisponivel = 0;
    $totalIndisponivel = 0;
    $totalEstoqueBaixo = 0;

    foreach ($produtos as $produto) {
        $statusProduto = classificarEstoque($produto["quantidade"]);

        if ($statusProduto === "Disponível") {
            $totalDisponivel++;
        } elseif ($statusProduto === "Estoque baixo") {
            $totalEstoqueBaixo++;
        } elseif ($statusProduto === "Indisponível") {
            $totalIndisponivel++;
        }
    }

    return [
        "estoqueNormal" => $totalDisponivel,
        "estoqueBaixo" => $totalEstoqueBaixo,
        "indisponiveis" => $totalIndisponivel,
        "totalProdutos" => count($produtos)
    ];
}

// Funções para exibição dos dados

function exibirVenda(array $produtos, int $id, int $quantidade): void
{
    echo "===== PROCESSAMENTO DA VENDA =====" . PHP_EOL;

    $vendaRealizada = realizarVenda($produtos, $id, $quantidade);

    if (!$vendaRealizada["sucesso"]) {
        echo $vendaRealizada["mensagem"];
        return;
    }

    echo "Produto: {$vendaRealizada["produto"]}" . PHP_EOL;
    echo "Preço unitário: R$ " . number_format((float)$vendaRealizada["precoUnitario"], 2, ",", ".") . PHP_EOL;
    echo "Quantidade comprada: {$vendaRealizada["quantidadeComprada"]}" . PHP_EOL;
    echo "Valor total: R$ " . number_format((float)$vendaRealizada["valorTotal"], 2, ",", ".") . PHP_EOL;
    echo "Estoque restante: {$vendaRealizada["estoqueRestante"]}" . PHP_EOL;

    echo PHP_EOL . $vendaRealizada["mensagem"] . PHP_EOL;
}

function exibirProdutosDisponiveis(array $produtos): void
{
    $produtosDisponiveis = listarProdutosDisponiveis($produtos);

    echo PHP_EOL . "===== PRODUTOS DISPONÍVEIS PARA VENDA =====" . PHP_EOL;

    for ($i = 0; $i < count($produtosDisponiveis); $i++) {
        echo $produtosDisponiveis[$i] . PHP_EOL;
    }
}

function exibirRelatorioEstoque(array $produtos): void
{
    $relatorioEstoque = gerarRelatorioEstoque($produtos);

    echo PHP_EOL . "===== RESUMO =====" . PHP_EOL;

    echo "Estoque normal: {$relatorioEstoque["estoqueNormal"]}" . PHP_EOL;
    echo "Estoque baixo: {$relatorioEstoque["estoqueBaixo"]}" . PHP_EOL;
    echo "Indisponíveis: {$relatorioEstoque["indisponiveis"]}" . PHP_EOL;
    echo "Total de produtos: {$relatorioEstoque["totalProdutos"]}" . PHP_EOL;
}

// Exibição final:

exibirVenda($produtos, $idProduto, $quantidadeComprada);
exibirProdutosDisponiveis($produtos);
exibirRelatorioEstoque($produtos);