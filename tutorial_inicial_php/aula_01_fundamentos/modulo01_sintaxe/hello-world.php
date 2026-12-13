<?php

// EXIBIÇÃO DE INFORMAÇÕES

// echo - exibição de conteúdo no terminal ou HTML
echo "Hello, World!\n";
echo 100 . "\n";

// print - exibição de conteúdo no terminal

print "Hello, World!\n";

// print_r() - inspeção de estruturas (arrays e objetos)

$linguagem = ["PHP","Java","C#"];

print_r($linguagem);

/* resultado:

Array
(
    [0] => PHP
    [1] => Java
    [2] => C#
)

*/

// var_dump() - inspeção de valores e tipos

$idade = 20;

var_dump($idade);

/* resultado:

int(20)

*/

