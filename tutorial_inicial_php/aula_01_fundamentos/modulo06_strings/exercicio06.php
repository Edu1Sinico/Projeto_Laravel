<?php

declare(strict_types=1);

// Lista original dos produtos 

$produtos = [
    [
        "id" => 1,
        "codigo" => "PROD-001",
        "nome" => "Mouse Gamer",
        "descricao" => "Mouse com iluminação RGB",
        "categoria" => "Periféricos",
        "preco" => 120.00,
        "quantidade" => 15
    ],
    [
        "id" => 2,
        "codigo" => "PROD-002",
        "nome" => "Teclado Mecânico",
        "descricao" => null,
        "categoria" => "Periféricos",
        "preco" => 250.00,
        "quantidade" => 3
    ],
    [
        "id" => 3,
        "codigo" => "PROD-003",
        "nome" => "Monitor",
        "descricao" => "Monitor Full HD",
        "categoria" => "Informática",
        "preco" => 900.00,
        "quantidade" => 5
    ]
];

$categoriasPermitidas = [
    "Informática",
    "Periféricos",
    "Acessórios"
];

// Dados recebidos para o cadastro de um novo produto:

$dadosFormulario = [
    "nome" => "    Headset Gamer    ",
    "descricao" => "   Headset com microfone integrado   ",
    "categoria" => "   Periféricos   ",
    "preco" => "150.00",
    "quantidade" => "8"
];

// Função para normalização dos dados
function normalizarDadosProduto(array $dados): array
{
    $dadosNormalizado["nome"] = trim($dados["nome"] ?? "");
    $dadosNormalizado["descricao"] = !empty(trim($dados["descricao"])) ? trim($dados["descricao"]) : null;
    $dadosNormalizado["categoria"] = trim($dados["categoria"] ?? "");
    $dadosNormalizado["preco"] = trim($dados["preco"] ?? "");
    $dadosNormalizado["quantidade"] = trim($dados["quantidade"] ?? "");

    return $dadosNormalizado;
}

// Função para validação dos dados
function validarDadosProduto(array $dados, array $categoriasPermitidas): array
{

    // Validação do nome (obrigatório, entre 3 e 100 caracteres.)
    $validacaoTamanhoNome = (bool) filter_var(
        mb_strlen($dados["nome"]),
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 3,
                "max_range" => 100
            ]
        ]
    );

    var_dump($validacaoTamanhoNome);

    if (!$validacaoTamanhoNome) {
        return [
            "sucesso" => false,
            "mensagem" => "Nome inválido! O nome precisa estar entre 3 e 100 caracteres."
        ];
    }

    // Validação da descrição (opcional, máximo de 255 caracteres.)

    if ($dados["descricao"] !== null && $dados["descricao"] > 255) {
        return [
            "sucesso" => false,
            "mensagem" => "Nome inválido! O nome precisa estar entre 3 e 100 caracteres."
        ];
    }

    return [
        "sucesso" => true,
        "mensagem" => "Os dados foram validados com sucesso!"
    ];
}

// Função para gerar o código do produto
function gerarCodigoProduto(int $id): string
{
    return "";
}

// Função para cadastrar um produto
function cadastrarProduto(array &$produtos, array $dados, array $categoriasPermitidas): array
{
    return [];
}

// Função para pesquisar produtos
function pesquisarProdutos(array $produtos, string $termo): array
{
    return [];
}

// Função para gerar uma descrição formatada
function gerarResumoProduto(array $produto): string
{
    return "";
}

$dadosFormulario = normalizarDadosProduto($dadosFormulario);

print_r($dadosFormulario);
var_dump($dadosFormulario["nome"]);

$status = validarDadosProduto($dadosFormulario, $categoriasPermitidas);

print_r($status);
