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
function validarVenda(array $produtos, int $quantidade): array
{
    if ($quantidade <= 0) {
        return [
            "sucesso" => false,
            "mensagem" => "Quantidade inválido"
        ];
    }

    foreach ($produtos as $produto) {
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
    $validacaoVenda = validarVenda($produtos, $quantidade);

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
        "valorTotal" => $valorTotal,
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
    foreach ($produtos as $produto) {
        $statusEstoque = classificarEstoque($produto["quantidade"]);

        
    }

    return [];
}

// Função para gerar um relatório de estoque
function gerarRelatorioEstoque(array $produtos): array
{
    return [];
}
