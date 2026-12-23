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

// 3.1. str_contains() - Verifica se a uma string contém determinado texto.

$produto = "Mouse Gamer RGB";

$resultado = str_contains($produto, "Gamer");

var_dump($resultado); // bool(true)

// A comparação diferencia letras maiúsculas de minúsculas (case-sensitive).

str_contains("Mouse Gamer", "mouse"); // false

// Podemos normalizar os textos antes da comparação:

$produto = "Mouse Gamer";
$pesquisa = "mouse";

$resultado = str_contains(
    mb_strtolower($produto, "UTF-8"),
    mb_strtolower($pesquisa, "UTF-8")
);

var_dump($resultado); // bool(true)

// 3.2. str_starts_with() e str_ends_with() - Verificam se uma string começa ou termina com determinado conteúdo.

$arquivo = "relatorio.pdf";

var_dump(str_starts_with($arquivo, "relatorio")); // bool(true)
var_dump(str_ends_with($arquivo, ".pdf")); // bool(true)

// 3.3. strpos() e stripos() - essas funções retornam a posição em que o conteúdo foi encontrado.

$texto = "Mouse Gamer";

var_dump(strpos($texto, "Gamer")); // int(6)

// stripos() - realiza a pesquisa sem diferenciar maiúsculas de minúsculas

var_dump(stripos("Mouse Gamer", "gamer")); // int(6)

// =======================================================================================================

// 4. Extração e substituição de strings

// 4.1. substr() e mb_substr() - Permitem extrair uma parte de uma string.

$codigo = "PROD-2027-001";

echo substr($codigo, 0, 4); // PROD

echo substr($codigo, 5, 4); // 2027

echo substr($codigo, -3);   // 001

// 4.2. str_replace() - Substitui ocorrências de um determinado conteúdo dentro de uma string.

$texto = "O produto Mouse está disponível.";

$resultado = str_replace(
    "Mouse",
    "Teclado",
    $texto
);

echo $resultado; // O produto Teclado está disponível.

// Também podemos realizar múltiplas substituições:

$texto = "Produto: {produto} | Quantidade: {quantidade}";

$resultado = str_replace(
    ["{produto}", "{quantidade}"],
    ["Mouse Gamer", "3"],
    $texto
);

echo $resultado; // Produto: Mouse Gamer | Quantidade: 3

// 4.3. strtr() - Outra função interessante para substituir conteúdos utilizando um array associativo.

$modelo = "Olá, {cliente}! Seu pedido {pedido} foi aprovado.";

$variaveis = [
    "{cliente}" => "Eduardo",
    "{pedido}" => "1025"
];

$mensagem = strtr($modelo, $variaveis);

echo $mensagem; // Olá, Eduardo! Seu pedido 1025 foi aprovado.

// =======================================================================================================

// 5. Conversão entre strings e arrays

// 5.1. explode() - Transforma uma string em um array utilizando um separador.

$categorias = "Informática,Periféricos,Acessórios";

$resultado = explode(",", $categorias);

print_r($resultado);

/*
    Resultado:

    Array
(
    [0] => Informática
    [1] => Periféricos
    [2] => Acessórios
)
*/

// 5.2. implode() - Realiza a operação inversa, unindo elementos de um array em uma string.

$categorias = [
    "Informática",
    "Periféricos",
    "Acessórios"
];

$resultado = implode(", ", $categorias);

echo $resultado; // Informática, Periféricos, Acessórios

// =======================================================================================================

// 6. Formatação de strings

// 6.1. sprintf() - Permite construir uma string utilizando marcadores de formatação.

$produto = "Mouse Gamer";
$quantidade = 3;
$preco = 120.00;

$mensagem = sprintf(
    "Produto: %s | Quantidade: %d | Preço: R$ %.2f",
    $produto,
    $quantidade,
    $preco
);

echo $mensagem;

/*
Marcador	Finalidade

%s	        String
%d	        Número inteiro
%f	        Número decimal
%.2f	    Decimal com duas casas
%05d	    Inteiro preenchido com zeros até cinco posições
%%	        Símbolo de porcentagem
*/

// Por exemplo, podemos gerar um código de produto:

$id = 25;

$codigo = sprintf("PROD-%05d", $id);

echo $codigo; // PROD-00025

// 6.2. printf() - Funciona de maneira semelhante ao sprintf(), mas exibe diretamente o resultado.

printf("Produto: %s", "Mouse Gamer"); // Produto: Mouse Gamer

// A diferença principal é que sprintf() retorna a string formatada, permitindo armazená-la e reutilizá-la.

// 6.3. Heredoc e Nowdoc

// O PHP também possui sintaxes próprias para declarar textos com múltiplas linhas.

// Heredoc: permite interpolação de variáveis.

$cliente = "Eduardo";
$produto = "Mouse Gamer";

$mensagem = <<<TEXTO
Olá, {$cliente}!

Seu pedido foi aprovado.
Produto adquirido: {$produto}.

Obrigado pela preferência!
TEXTO;

echo $mensagem;

// Nowdoc: não realiza interpolação de variáveis.

$mensagem = <<<'TEXTO'
Olá, {$cliente}!

Seu pedido foi aprovado.
TEXTO;

// Heredoc e Nowdoc são especialmente úteis para mensagens extensas, modelos de e-mail e templates textuais.

// =======================================================================================================

// 7. Funções nativas para validação

// Quando começarmos a receber dados através de formulários HTML, precisaremos verificar se as informações são válidas.

// 7.1. is_numeric() - Verifica se determinado valor é um número ou uma string numérica.

var_dump(is_numeric("120.50")); // true
var_dump(is_numeric("25"));     // true
var_dump(is_numeric("abc"));    // false
var_dump(is_numeric("12abc"));  // false

// Devemos validar antes de converter.

$preco = "120.50";

if (is_numeric($preco)) {
    $preco = (float) $preco;
} else {
    echo "Preço inválido.";
}

// Isso é importante porque uma conversão direta pode mascarar informações inválidas:

$valor = (int) "25abc";

echo $valor; // 25

// 7.2. filter_var() - disponibiliza diferentes filtros para validação e tratamento de dados.

// Validando um e-mail:

$email = "eduardo@exemplo.com";

if (filter_var($email, FILTER_VALIDATE_EMAIL) !== false) {
    echo "E-mail válido.";
} else {
    echo "E-mail inválido.";
}

// Validando um número inteiro:

$quantidade = "15";

$resultado = filter_var(
    $quantidade,
    FILTER_VALIDATE_INT
);

var_dump($resultado); // int(15)

// Também podemos estabelecer limites:

$quantidade = "15";

$resultado = filter_var(
    $quantidade,
    FILTER_VALIDATE_INT,
    [
        "options" => [
            "min_range" => 1,
            "max_range" => 100
        ]
    ]
);

// Se a quantidade estiver fora do intervalo ou não for um inteiro válido, o resultado será false.

/*
Filtro	                    Finalidade

FILTER_VALIDATE_EMAIL	    Validar o formato de e-mail.
FILTER_VALIDATE_INT	        Validar números inteiros.
FILTER_VALIDATE_FLOAT	    Validar números decimais.
FILTER_VALIDATE_URL	        Validar o formato de URLs.
FILTER_VALIDATE_IP	        Validar endereços IP.
FILTER_VALIDATE_BOOLEAN	    Interpretar valores booleanos.
*/

// 7.3. Validação, normalização e conversão

// São três operações diferentes que utilizaremos frequentemente.

/*
    Dado recebido: "  25  "
                ↓
    Normalização — trim(): "25"
                ↓
    Validação — filter_var(): Inteiro válido
                ↓ 
    Resultado tipado: int(25)
*/

// Nesse exemplo, o próprio FILTER_VALIDATE_INT já retorna o inteiro convertido quando a validação é bem-sucedida.

// =======================================================================================================

// 8. Expressões regulares — Introdução

// As expressões regulares, também conhecidas como Regex, permitem verificar padrões mais específicos dentro de strings.

// 8.1. preg_match() - Verifica se determinado texto corresponde a um padrão.

$codigo = "PROD-001";

$resultado = preg_match(
    '/^PROD-[0-9]{3}$/',
    $codigo
);

var_dump($resultado); // int(1)

/*
    Entendendo o padrão:
    
    Elemento	    Significado
    ^	            Início do texto
    PROD-	        Conteúdo literal obrigatório
    [0-9]	        Um dígito de 0 a 9
    {3}	            Exatamente três ocorrências
    $	            Final do texto
*/

// 8.2. preg_replace() - Permite substituir conteúdos utilizando expressões regulares.

$telefone = "(19) 99999-1234";

$telefoneTratado = preg_replace(
    '/[^0-9]/',
    '',
    $telefone
);

echo $telefoneTratado; // 19999991234

// Nesse caso, removemos todos os caracteres que não são dígitos.

// =======================================================================================================

// 9. Tratamento de strings para HTML

// Imagine que um usuário cadastre um produto com o seguinte nome:

$nome = "<script>alert('Teste');</script>";

// Se inserirmos diretamente esse conteúdo em uma página HTML, o navegador poderá interpretá-lo como código JavaScript.

// Para evitar esse comportamento em contextos de texto HTML, utilizaremos:

echo htmlspecialchars(
    $nome,
    ENT_QUOTES | ENT_SUBSTITUTE,
    "UTF-8"
);

// O conteúdo será convertido em entidades HTML.

//  Resultado: &lt;script&gt;alert(&#039;Teste&#039;);&lt;/script&gt;

/*
O navegador apresentará o conteúdo como texto, em vez de executá-lo.

Esse tratamento ajuda a prevenir vulnerabilidades conhecidas como XSS (Cross-Site Scripting).

Um detalhe importante: devemos preservar os dados originais e aplicar o escape no momento da apresentação em HTML.

Função	                        Responsabilidade

trim()	                        Normalizar espaços.
filter_var()	                Validar determinados formatos.
htmlspecialchars()	            Escapar conteúdo para apresentação em HTML.
PDO com prepared statements	    Separar parâmetros de comandos SQL.

Cada ferramenta resolve um problema diferente. A função htmlspecialchars(), por exemplo, não substitui a proteção contra SQL Injection.

Estudaremos esses conceitos com mais profundidade durante o CRUD
*/

// =======================================================================================================

// 10. Funções nativas complementares

/*
    Função	            Responsabilidade
    
    round()	            Arredondar valores numéricos.
    min()	            Obter o menor valor.
    max()	            Obter o maior valor.
    in_array()	        Verificar se um elemento existe no array.
    array_key_exists()	Verificar se uma chave existe.
    array_unique()      Remover valores duplicados.
    json_encode()	    Converter dados para JSON.
    json_decode()	    Converter JSON para dados PHP.
*/

// Exemplo: in_array():

$categoriasPermitidas = [
    "Informática",
    "Periféricos",
    "Acessórios"
];

$categoria = "Periféricos";

if (in_array($categoria, $categoriasPermitidas, true)) {
    echo "Categoria válida.";
}

// O terceiro parâmetro true habilita a comparação estrita.

// Exemplo: array_key_exists():

$produto = [
    "nome" => "Mouse Gamer",
    "descricao" => null
];

var_dump(isset($produto["descricao"])); // bool(false)

var_dump(array_key_exists("descricao", $produto)); //bool(true)

// A chave existe, mas seu valor é nulo. Essa é a diferença entre as duas verificações.

// Exemplo: JSON:

$produto = [
    "id" => 1,
    "nome" => "Mouse Gamer",
    "preco" => 120.00
];

$json = json_encode(
    $produto,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

echo $json;

/*
Resultado (em JSON):

{
    "id": 1,
    "nome": "Mouse Gamer",
    "preco": 120
}
*/

// Podemos realizar a operação inversa:

$produtoConvertido = json_decode($json, true);

echo $produtoConvertido["nome"];

// O segundo parâmetro true faz com que objetos JSON sejam convertidos em arrays associativos.


