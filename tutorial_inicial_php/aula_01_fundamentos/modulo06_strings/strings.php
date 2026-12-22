<?php

// 1. Tratamento e normalização de strings

// 1.1. trim(), ltrim() e rtrim()

// trim() - remove espaços em branco das extremidades da string:

$nome = "     Mouse Gamer     ";
$nomeTratado = trim($nome);
var_dump($nomeTratado); // string(11) "Mouse Gamer"


// ltrim() - Remove os caracteres da esquerda (início)
// rtrim() - Remove os caracteres da direita (final)

// 1.2. strtlower() e strtupper()
// Permitem converter textos para letras minúsculas ou maiúsculas.

$nome = "Mouse Gamer";

echo strtolower($nome); // mouse gamer

echo strtoupper($nome); // MOUSE GAMER

// 1.3. ucfirst() e ucwords()
// Permitem modificar as letras iniciais de um texto.

$nome = "mouse gamer";

echo ucfirst($nome); // Mouse gamer

echo ucwords($nome); // Mouse Gamer

// Podemos combinar funções:

$nome = "   MOUSE GAMER   ";

$nomeTratado = ucwords(strtolower(trim($nome)));

echo $nomeTratado; // Mouse Gamer

// =======================================================================================================

// 2. Strings, UTF-8 e caracteres acentuados

// Verificar se a extensão "mbstring" está habilitada: php -m | findstr mbstring 

// Considere

$texto = "Descrição";
echo strlen($texto); // 11

/*
O resultado será 11, apesar de a palavra possuir apenas nove caracteres.

Isso acontece porque strlen() retorna o comprimento da string em bytes, e alguns caracteres ocupam mais de um byte em UTF-8.

Para trabalhar corretamente com esses caracteres, utilizaremos as funções da extensão mbstring.
*/

$texto = "Descrição";

echo strlen($texto);              // 11
echo mb_strlen($texto, "UTF-8");  // 9

/*
Outras funções equivalentes:

Função tradicional	    Alternativa multibyte
strlen()	            mb_strlen()
strtolower()	        mb_strtolower()
strtoupper()	        mb_strtoupper()
substr()	            mb_substr()
strpos()	            mb_strpos()
stripos()	            mb_stripos()

*/

// Por exemplo:

$texto = "COMPUTAÇÃO EM NUVEM";

echo mb_strtolower($texto, "UTF-8"); // computação em nuvem

// =======================================================================================================

// 3. Pesquisa de informações em strings

