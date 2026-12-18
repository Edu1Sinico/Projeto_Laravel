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

