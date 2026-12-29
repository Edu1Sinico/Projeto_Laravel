<?php

declare(strict_types=1);

// 1. Introdução

$titulo = "Estudos de PHP";
$nome = "Aluno";
$modulo = 7;

// 2. Renderização condicional
$produto = [
    "nome" => "Mouse Gamer",
    "quantidade" => 15
];

// 3. Renderização de listas com foreach

$produtos = [
    [
        "id" => 1,
        "nome" => "Mouse Gamer",
        "preco" => 120.00,
        "quantidade" => 15
    ],
    [
        "id" => 2,
        "nome" => "Teclado Mecânico",
        "preco" => 250.00,
        "quantidade" => 3
    ],
    [
        "id" => 3,
        "nome" => "Monitor",
        "preco" => 900.00,
        "quantidade" => 0
    ]
];

// 4. Integração com funções PHP

function classificarEstoque(int $quantidade): string
{
    return match (true) {
        $quantidade < 0 => "Valor inválido",
        $quantidade === 0 => "Indisponível",
        $quantidade <= 5 => "Estoque baixo",
        default => "Disponível"
    };
}

// Também podemos criar uma função para determinar a classe CSS correspondente à classificação.

function obterClasseEstoque(int $quantidade): string
{
    return match (classificarEstoque($quantidade)) {
        "Disponível" => "estoque-normal",
        "Estoque baixo" => "estoque-baixo",
        "Indisponível" => "estoque-indisponivel",
        default => "estoque-invalido"
    };
}

// 5. Segurança Web — Introdução ao XSS

// Criando uma função auxiliar - A função transforma caracteres especiais em entidades HTML.
function escaparHtml(string $texto): string
{
    return htmlspecialchars(
        $texto,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}

/*

Parâmetro	        Responsabilidade

$texto	            Conteúdo que será escapado.
ENT_QUOTES	        Converte aspas simples e duplas.
ENT_SUBSTITUTE	    Substitui sequências inválidas de caracteres Unicode.
"UTF-8" 	        Define a codificação utilizada.

O operador |, nesse caso, é um operador bit a bit utilizado para combinar as opções da função.

*/


?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>1. Sintaxe tradicional e abrevidada</h1>

    <!--

        Sintaxe Tradicional:
        <h1><?php echo $titulo; ?></h1>

        Sintaxe Abreviada:
        <h1><?= $titulo ?></h1>

    -->

    <h2>Olá, <?= $nome ?>!</h2>

    <p>
        Estamos estudando o módulo
        <?= $modulo ?>.
    </p>

    <h1>2. Renderização condicional</h1>

    <h2><?= $produto["nome"] ?></h2>

    <?php if ($produto["quantidade"] > 0): ?>

        <p>Produto disponível</p>

        <button>Comprar</button>

    <?php else: ?>

        <p>Produto indisponível</p>

        <button disabled>Comprar</button>

    <?php endif; ?>

    <h1>3. Renderização de listas com foreach</h1>

    <h2>Produtos cadastrados:</h2>

    <ul>
        <?php foreach ($produtos as $produto): ?>
            <li>
                <?= htmlspecialchars($produto["nome"], ENT_QUOTES, "UTF-8") ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Tabelas gerenciadas dinâmicamente:</h2>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Produto</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td><?= $produto["id"] ?></td>
                    <td><?= escaparHtml($produto["nome"]) ?></td>
                    <td><?= escaparHtml($produto["descricao"] ?? "Sem descrição") ?></td>
                    <td>R$ <?= number_format($produto["preco"], 2, ",", ".") ?></td>
                    <td><?= $produto["quantidade"] ?></td>
                    <td class="<?= obterClasseEstoque($produto["quantidade"]) ?>"><?= classificarEstoque($produto["quantidade"]) ?></td> <!-- 4. Integração com funções PHP -->
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Tratamento de listas vazias:</h2>

    <?php if (count($produtos) === 0): ?>

        <p>Nenhum produto cadastrado.</p>

    <?php else: ?>

        <ul>
            <?php foreach ($produtos as $produto): ?>

                <li>
                    <?= htmlspecialchars(
                        $produto["nome"],
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        "UTF-8"
                    ) ?>
                </li>

            <?php endforeach; ?>
        </ul>

    <?php endif; ?>


</body>

</html>