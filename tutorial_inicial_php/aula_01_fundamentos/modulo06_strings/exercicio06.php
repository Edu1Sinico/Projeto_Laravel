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
    $descricao = trim($dados["descricao"] ?? "");

    $dadosNormalizado["nome"] = trim($dados["nome"] ?? "");
    $dadosNormalizado["descricao"] = $descricao === "" ? null : $descricao;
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
    $tamanhoNome = mb_strlen($dados["nome"], "UTF-8");

    if ($tamanhoNome < 3 || $tamanhoNome > 100) {
        $erros[] = "Nome inválido! O nome precisa estar entre 3 e 100 caracteres.";
    }

    // Validação da descrição (opcional, máximo de 255 caracteres)

    $tamanhoDescricao = 0;

    if (isset($dados["descricao"])) {
        $tamanhoDescricao = mb_strlen($dados["descricao"], "UTF-8");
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

    $preco = filter_var(
        $dados["preco"],
        FILTER_VALIDATE_FLOAT
    );

    if ($preco === false) {
        $erros[] = "Preço inválido! Informe um valor numérico.";
    } elseif (!is_finite($preco) || $preco <= 0) { // A função is_finite() também garante que o valor seja finito.
        $erros[] = "Preço inválido! Informe um valor maior que zero.";
    }

    // Validação da quantidade (número inteiro válido, maior ou igual a zero)

    $quantidade = filter_var(
        $dados["quantidade"],
        FILTER_VALIDATE_INT,
        [
            "options" => [
                "min_range" => 0
            ]
        ]
    );

    if ($quantidade === false) {
        $erros[] = "Quantidade inválida! Informe um número inteiro maior ou igual a zero.";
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
    return sprintf("PROD-%03d", $id);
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

    // Caso não exista nenhum produto cadastrado, ele atribui 1 no lugar.
    $novoId = empty($produtosIDs) ? 1 : max($produtosIDs) + 1;

    $codigoProduto = gerarCodigoProduto($novoId);

    // Conversão de preço e quantidade

    $precoConvertido = (float) $dadosFormulario["preco"];
    $qtdeConvertido = (int) $dadosFormulario["quantidade"];

    // Adicionando o produto ao array original
    $novoProduto = [
        "id" => $novoId,
        "codigo" => $codigoProduto,
        "nome" => $dadosFormulario["nome"],
        "descricao" => $dadosFormulario["descricao"],
        "categoria" => $dadosFormulario["categoria"],
        "preco" => $precoConvertido,
        "quantidade" => $qtdeConvertido
    ];

    $produtos[] = $novoProduto;

    return [
        "sucesso" => true,
        "mensagem" => "Produto cadastrado com sucesso!",
        "produto" => $novoProduto
    ];
}

// Função para pesquisar produtos
function pesquisarProdutos(array $produtos, string $termo = ""): array
{
    // Lista de produtos encontrados
    $produtosEncontrados = [];

    // Normalizando o termo
    $termoNormalizado = mb_strtolower(trim($termo), "UTF-8");

    // Retornar todos os produtos quando o termo estiver vazio.
    if ($termoNormalizado === "") {
        return [
            "listaProdutos" => $produtos,
            "qtdeProdutos" => count($produtos),
            "encontrado" => count($produtos) > 0
        ];
    }

    foreach ($produtos as $produto) {
        // Encontrando os produtos pelo nome e descrição
        $produtoEncontradoNome = str_contains(mb_strtolower($produto["nome"] ?? ""), $termoNormalizado);
        $produtoEncontradoDesc = str_contains(mb_strtolower($produto["descricao"] ?? ""), $termoNormalizado);

        if (!$produtoEncontradoNome && !$produtoEncontradoDesc) {
            continue;
        }

        $produtosEncontrados[] = $produto;
    }

    if (count($produtosEncontrados) === 0) {
        return [
            "listaProdutos" => [],
            "qtdeProdutos" => 0,
            "encontrado" => false
        ];
    }

    return [
        "listaProdutos" => $produtosEncontrados,
        "qtdeProdutos" => count($produtosEncontrados),
        "encontrado" => count($produtosEncontrados) > 0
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

function exibirCadastroProduto(array $statusCadastro): void
{
    echo "\n===== CADASTRO DE PRODUTO =====\n\n";

    if (!$statusCadastro["sucesso"]) {
        echo "\nErro(s) ao realizar o cadastro do produto:\n";
        foreach ($statusCadastro["erros"] as $erro) {
            echo "• " . $erro . "\n";
        }
    } else {
        echo $statusCadastro["mensagem"] . "\n\n";

        echo gerarResumoProduto($statusCadastro["produto"]);
    }
}

function exibirProdutos(array $produtosEncontrados, string $termo = ""): void
{
    echo "\n===== PESQUISA DE PRODUTOs =====\n\n";

    echo "Termo pesquisado: {$termo}\n";
    echo "Produtos encontrados: {$produtosEncontrados["qtdeProdutos"]}\n\n";

    if ($produtosEncontrados["encontrado"]) {
        foreach ($produtosEncontrados["listaProdutos"] as $produto) {
            echo gerarResumoProduto($produto) . "\n\n";
            echo "-----------------------------\n\n";
        }
    } else {
        echo "Nenhum produto encontrado!\n\n";
    }
}

// Resultado: 

$statusCadastro = cadastrarProduto($produtos, $dadosFormulario, $categoriasPermitidas);

exibirCadastroProduto($statusCadastro);

echo "\n\nInforme um termo para consulta de produtos: ";
$termo = trim(fgets(STDIN) ?: "");

$produtosEncontrados = pesquisarProdutos($produtos, $termo);

exibirProdutos($produtosEncontrados, $termo);

echo "===== RESUMO =====\n\n";
echo "Total de produtos cadastrados: " . count($produtos) . "\n\n";
