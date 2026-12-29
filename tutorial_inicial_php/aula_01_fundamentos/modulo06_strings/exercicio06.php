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
    "nome" => "  Headset Gamer   ",
    "descricao" => "   Headset com microfone integrado    ",
    "categoria" => "   Periféricos   ",
    "preco" => "    150.00    ",
    "quantidade" => "   8   "
];

// Função para normalização dos dados
function normalizarDadosProduto(array $dados): array
{
    $dadosNormalizado["nome"] = trim($dados["nome"] ?? "");
    $dadosNormalizado["descricao"] = !empty($dados["descricao"]) ? trim($dados["descricao"]) : null;
    $dadosNormalizado["categoria"] = trim($dados["categoria"] ?? "");
    $dadosNormalizado["preco"] = trim($dados["preco"] ?? "");
    $dadosNormalizado["quantidade"] = trim($dados["quantidade"] ?? "");

    return $dadosNormalizado;
}

// Função para validação dos dados
function validarDadosProduto(array $dados, array $categoriasPermitidas): array
{
    $erros = [];

    // Validação do nome (obrigatório, entre 3 e 100 caracteres)
    $tamanhoNome = mb_strlen($dados["nome"]);

    if ($tamanhoNome < 3 || $tamanhoNome > 100) {
        $erros[] = "Nome inválido! O nome precisa estar entre 3 e 100 caracteres.";
    }

    // Validação da descrição (opcional, máximo de 255 caracteres)

    $tamanhoDescricao = 0;

    if (isset($dados["descricao"])) {
        $tamanhoDescricao = mb_strlen($dados["descricao"]);
    }

    if ($tamanhoDescricao > 255) {
        $erros[] = "Descrição inválida! Valor máximo de caracteres: 255.";
    }

    // Validação de categoria (deve existir no array de categorias permitidas)

    $categoriaInformada = $dados["categoria"];

    if (!in_array($categoriaInformada, $categoriasPermitidas, true)) {
        $erros[] = "Categoria inválida! Categoria informada não corresponde com nosso histórico.";
    }

    // Validação de preço (número válido e maior que zero)

    $validacaoPreco = is_numeric($dados["preco"]);

    if (!$validacaoPreco) {
        $erros[] = "Preço inválida! Por favor, informe apenas números.";
    }

    $validacaoPreco = filter_var(
        (float) $dados["preco"],
        FILTER_VALIDATE_FLOAT,
        [
            "options" => [
                "min_range" => 1
            ]
        ]
    );

    if (!$validacaoPreco) {
        $erros[] = "Preço inválida! Por favor, informe um valor maior que zero.";
    }

    // Validação da quantidade (número inteiro válido, maior ou igual a zero)

    $validacaoNumero = is_numeric($dados["quantidade"]);

    if (!$validacaoNumero) {
        $erros[] = "Quantidade inválida! Por favor, informe apenas números.";
    }

    $validacaoNumero = filter_var(
        (int) $dados["quantidade"],
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 0
            ]
        ]
    );

    if (!$validacaoNumero) {
        $erros[] = "Quantidade inválida! Por favor, informe um valor maior ou igual a zero.";
    }

    if (!empty($erros)) {
        return [
            "sucesso" => false,
            "erros" => $erros
        ];
    }

    return [
        "sucesso" => true,
        "erros" => [],
    ];
}

// Função para gerar o código do produto
function gerarCodigoProduto(int $id): string
{
    $codigo = sprintf("PROD-%03d", $id);

    return $codigo;
}

// Função para cadastrar um produto
function cadastrarProduto(array &$produtos, array $dados, array $categoriasPermitidas): array
{
    // Normalização e validação dos dados
    $dadosFormulario = normalizarDadosProduto($dados);

    $status = validarDadosProduto($dadosFormulario, $categoriasPermitidas);

    if (!$status["sucesso"]) {
        return $status;
    }

    // Geração do código do produto
    $produtosIDs = array_column($produtos, "id");

    $codigoProduto = gerarCodigoProduto(max($produtosIDs) + 1);

    // Conversão de preço e quantidade

    $precoConvertido = (float) $dadosFormulario["preco"];
    $qtdeConvertido = (int) $dadosFormulario["quantidade"];

    // Adicionando o produto ao array original
    $produtos[] = [
        "id" => max($produtosIDs) + 1,
        "codigo" => $codigoProduto,
        "nome" => $dadosFormulario["nome"],
        "descricao" => $dadosFormulario["descricao"],
        "categoria" => $dadosFormulario["categoria"],
        "preco" => $precoConvertido,
        "quantidade" => $qtdeConvertido
    ];

    return [
        "sucesso" => true,
        "mensagem" => "Produto cadastrado com sucesso!",
        "indice" => max($produtosIDs)
    ];
}

// Função para pesquisar produtos
function pesquisarProdutos(array $produtos, string $termo = ""): array
{
    // Lista de produtos encontrados
    $produtosEncontrados = [];
    $qtdeProdutosEncontrados = 0;

    // Normalizando o termo
    $termoNormalizdo = trim(mb_strtolower($termo)) ?? "";

    // Retornar todos os produtos quando o termo estiver vazio.
    if (empty($termoNormalizdo)) {
        return [
            "listaProdutos" => $produtos,
            "qtdeProdutos" => count($produtos),
            "encontrado" => true
        ];
    }

    foreach ($produtos as $produto) {
        // Encontrando os produtos pelo nome e descrição
        $produtoEncontradoNome = str_contains(mb_strtolower($produto["nome"] ?? ""), $termoNormalizdo);
        $produtoEncontradoDesc = str_contains(mb_strtolower($produto["descricao"] ?? ""), $termoNormalizdo);

        if (!$produtoEncontradoNome && !$produtoEncontradoDesc) {
            continue;
        }

        if ($produtoEncontradoNome) {
            $produtosEncontrados[] = $produto;
            $qtdeProdutosEncontrados++;
        }

        if ($produtoEncontradoDesc) {
            $produtosEncontrados[] = $produto;
            $qtdeProdutosEncontrados++;
        }
    }

    if (count($produtosEncontrados) === 0) {
        return [
            "mensagem" => "Nenhum produto encontrado.",
            "qtdeProdutos" => 0,
            "encontrado" => false
        ];
    }

    return [
        "listaProdutos" => $produtosEncontrados,
        "qtdeProdutos" => $qtdeProdutosEncontrados,
        "encontrado" => true
    ];
}

// Função para gerar uma descrição formatada
function gerarResumoProduto(array $produto): string
{
    // Modelo da mensagem em Nowdoc
    $modelo = <<<'TEXTO'
        Código: {codigo}
        Produto: {nome}
        Descrição: {descricao}
        Categoria: {categoria}
        Preço: R$ {preco}
        Estoque: {quantidade} unidades
    TEXTO;

    $variaveis = [
        "{codigo}" => $produto["codigo"],
        "{nome}" => $produto["nome"],
        "{descricao}" => $produto["descricao"] ?? "Sem Descrição",
        "{categoria}" => $produto["categoria"],
        "{preco}" => number_format($produto["preco"], 2, ",", "."),
        "{quantidade}" => $produto["quantidade"]
    ];

    // Substituindo os marcadores pelo seu devido valor:
    $mensagem = strtr($modelo, $variaveis);

    return $mensagem;
}

// Funções adicionais para exibição

function exibirCadastroProduto(array &$produtos, array $dadosFormulario, array $categoriasPermitidas): void
{
    echo "\n===== CADASTRO DE PRODUTO =====\n\n";

    $statusCadastro = cadastrarProduto($produtos, $dadosFormulario, $categoriasPermitidas);

    if (!$statusCadastro["sucesso"]) {
        echo "\nErro(s) ao realizar o cadastro do produto:\n";
        foreach ($statusCadastro["erros"] as $erro) {
            echo "• " . $erro . "\n";
        }
    } else {
        echo $statusCadastro["mensagem"] . "\n\n";

        echo gerarResumoProduto($produtos[$statusCadastro["indice"]]);
    }
}

function exibirProdutos(array $produtos, string $termo = ""): void
{
    $produtosEncontrados = pesquisarProdutos($produtos, $termo);

    echo "\n===== PESQUISA DE PRODUTOs =====\n\n";

    echo "Termo pesquisado: {$termo}\n";
    echo "Produtos encontrados: {$produtosEncontrados["qtdeProdutos"]}\n\n";

    if ($produtosEncontrados["encontrado"]) {
        foreach ($produtosEncontrados["listaProdutos"] as $produto) {
            echo gerarResumoProduto($produto) . "\n\n";
            echo "-----------------------------\n\n";
        }
    } else {
        echo $produtosEncontrados["mensagem"] . "\n\n";
    }
}

// Resultado: 

exibirCadastroProduto($produtos, $dadosFormulario, $categoriasPermitidas);

echo "\n\nInforme um termo para consulta de produtos: ";
$termo = trim(fgets(STDIN));

exibirProdutos($produtos, $termo);

echo "===== RESUMO =====\n\n";
echo "Total de produtos cadastrados: " . count($produtos) . "\n\n";
