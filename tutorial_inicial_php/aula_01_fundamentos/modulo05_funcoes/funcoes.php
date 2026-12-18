<?php

// declare(strict_types=1);

// 1. Declaração de funções

// Sintaxe:

function nomeDaFuncao($parametro)
{
    // Instruções
    $resultado = $parametro; // Apenas de exemplo

    return $resultado;
}

// Exemplo:

function calcuclarSubtotal($preco, $quantidade)
{
    return $preco * $quantidade;
}

$subtotal = calcuclarSubtotal(150.00, 3);

echo $subtotal; // 450

// =======================================================================================================

// 2. Tipagem de parâmetros e retornos

// Embora o PHP possua tipagem dinâmica, podemos declarar os tipos esperados pelos parâmetros e pelo retorno de uma função.

function calcularSubtotal(float $preco, int $quantidade): float
{
    return $preco * $quantidade;
}

/*
Principais tipos e suas finalidades:

Tipo	    Finalidade

string	    Textos
int	        Números inteiros
float	    Números de ponto flutuante
bool	    Valores booleanos
array	    Arrays
object	    Objetos
void	    Função sem retorno de valor
mixed	    Aceita qualquer tipo
?array	    Array ou null
?string	    String ou null
*/

// =======================================================================================================

// 3. Tipagem estrita - strict_types

function somar(int $a, int $b): int
{
    return $a + $b;
}

echo somar("10", "20"); // 30

// Apesar de os parâmetros esperrem inteiros, o PHP consegue converter essas strings numéricas automaticamente.

// Podemos modificar esse comportamento utilizando: "declare(strict_types=1);"

// Após esse ajuste, será lançado um "typeError" dentro do parâmetro do método.

// =======================================================================================================

// 4. Parâmetros opcionais e valores padrão

// Podemos definir valores padrão para os parâmetros de uma função

function calcularDesconto(float $valor, float $percentual = 10): float
{
    return $valor * ($percentual / 100);
}

// Agora podemos chamar a função de duas maneiras:

echo calcularDesconto(200.00);     // 20
echo calcularDesconto(200.00, 15); // 30

// Obs.: Os parâmetros obrigatórios devem ser declarados antes do parâmetros opcionais

// 4.1. Argumentos nomeados

$desconto = calcularDesconto(valor: 200.00, percentual: 15);

// Também podemos alterar a ordem dos argumentos nomeados

$desconto = calcularDesconto(percentual: 15, valor: 200.00);

// =======================================================================================================

// 5. Retornos nulos e Union Types

// Caso não retorna alguma array, podemos utilizar "?array" para retornar um valor nulo

function buscarProduto(array $produtos, int $id): ?array
{
    foreach ($produtos as $produto) {
        if ($produto["id"] === $id) {
            return $produto;
        }
    }

    return null;
}

// Utilização de exemplo:

/*
    $produto = buscarProduto($produtos, 4);

    if($produto === null) {
        echo "Produto não encontrado.";
    } else {
        echo $produto["nome"];
    }
*/

// Outra maneira de declarar o mesmo retorno seria:

function buscarProduto2(array $produtos, int $id): array|null
{
    // Implementação

    return null;
}

// Essa sintaxe é conhecida como "Union Types"

// Outro exemplo:

function processarCodigo(int|string $codigo): string
{
    return (string) $codigo;
}

// =======================================================================================================

// 6. Escopo de variáveis

// Uma particularidade importante do PHP é que as variáveis declaradas fora de uma função não ficam automaticamente disponíveis dentro dela.

// Exemplo:

$preco = 150.00;

function exibirPreco(): void
{
    // echo $preco;
}

// Podemos resolver esse problema utilizando passando o valor pelo parâmetro, ou, utilizando a palavra-chave "global":

function exibirPreco2(): void
{
    global $preco;

    echo $preco;
}

// =======================================================================================================

// 7. Passagem por valor e por referência

// 7.1. Passagem por valor - Por padrão, os argumentos são passados por valor.

function atualizarEstoque(int $quantidade): void
{
    $quantidade -= 3;
}

$estoque = 10;

atualizarEstoque($estoque);

echo $estoque; // 10

// 7.2. Passagem por referência - Podemos utilizar "&" na declaração do parâmetro

function atualizarEstoque2(int &$quantidade): void
{
    $quantidade -= 3;
}

atualizarEstoque2($estoque);

echo $estoque; // 7

// Também podemos trabalhar com referências em arrays

function adicionarProduto(array &$produtos, array $produto): void
{
    $produtos[] = $produto;
}

/*
    Entretanto, devemos utilizar referências conscientemente, pois elas permitem que funções modifiquem dados externos.

    Uma alternativa seria retornar o array atualizado
*/

function adicionarProduto2(array $produtos, array $produto): array
{
    $produtos[] = $produto;

    return $produtos;
}

// $produtos = adicionarProduto2($produtos, $novoProduto);

// =======================================================================================================

// 8. Early Return - retornos antecipados

// O "early return" permite encerrar uma função assim que determinada condição for atendida, evitando estruturas condicionais excessivamente aninhadas.

// Implementação tradicional

function validarVenda(int $quantidade, int $estoque): string
{
    if ($quantidade > 0) {
        if ($estoque >= $quantidade) {
            return "Venda válida.";
        } else {
            return "Estoque insuficiente.";
        }
    } else {
        return "Quantidade inválida.";
    }
}

// Implantação utilizando early return

function validarVenda2(int $quantidade, int $estoque): string
{

    if ($quantidade <= 0) {
        return "Quantidade inválida.";
    }

    if ($quantidade > $estoque) {
        return "Estoque insuficiente.";
    }

    return "Venda válida.";
}

// Essas verificações inicias também são conhecidas como "guard clauses".

// =======================================================================================================

// 9. Retornando múltiplas informações

// Em PHP, podemos utilizar arrays associativos para retornar resultados mais completos de uma operação.

function validarEstoque(int $quantidade, int $estoque): array
{

    if ($quantidade <= 0) {
        return [
            "sucesso" => false,
            "mensagem" => "Quantidade inválida."
        ];
    }

    if ($quantidade > $estoque) {
        return [
            "sucesso" => false,
            "mensagem" => "Estoque insuficiente."
        ];
    }

    return [
        "sucesso" => true,
        "mensagem" => "Estoque suficiente."
    ];
}

// Utilzação:

$resultado = validarEstoque(3, 10);

if ($resultado["sucesso"]) {
    echo "Podemos prosseguir com a venda.";
} else {
    echo $resultado["mensagem"];
}

// Esse padrão permite separar a responsabilidade de validar uma operação da responsabilidade de apresentar seu resultado.

// =======================================================================================================

// 10. Funções anônimas e Arrow Functions

// O PHP também permite criar funções sem um nome declarado

// Função anônima

$calcularTotal = function (float $preco, int $quantidade): float {
    return $preco * $quantidade;
};

echo $calcularTotal(150.00,3);

// Arrow Function - Permite escrever funções compostas por uma única expressão de maneira simplificada.

$calcularTotal = fn(float $preco, int $quantidade): float => $preco * $quantidade;

echo $calcularTotal(150.00,3);

// Essas funções são especialmente úteis quando combinadas com funções nativas de manipulação de arrays.

// Exemplos com métodos de manipulação de arrays:

// array_filter() - Filtra elementos de um array de acordo com uma condição

/*
$produtosDisponiveis = array_filter(
    $produtos, // array
    fn(array $produto): bool => $produto["quantidade"] > 0
);
*/

// array_map() - Transforma os elementos de um array

/*
$nomesProdutos = array_map (
    fn(array $produto): string => $produto["nome"],
    $produtos // array
);
*/

// array_reduce() - Reduz os elementos de um array a um único resultado:

/*
$valorTotalEstoque = array_reduce(
    $produtos, // array
    fn(float $total, array $produto): float =>
        $total + ($produto["preco"] * $produto["quantidade"]),
    0.0
);
*/
