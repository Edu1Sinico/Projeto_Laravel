<?php

// 1. Declaração de funções

// Sintaxe:

function nomeDaFuncao($parametro) {
    // Instruções
    $resultado = $parametro; // Apenas de exemplo

    return $resultado;
}

// Exemplo:

function calcuclarSubtotal($preco, $quantidade){
    return $preco * $quantidade;
}

$subtotal = calcuclarSubtotal(150.00, 3);

echo $subtotal; // 450

// =======================================================================================================

// 2. Tipagem de parâmetros e retornos

// Embora o PHP possua tipagem dinâmica, podemos declarar os tipos esperados pelos parâmetros e pelo retorno de uma função.

function calcularSubtotal(float $preco, int $quantidade): float {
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