# Fundamentos do PHP --- Guia de estudos

> Etapa 01 \| PHP 8.x \| Revisão teórica e prática dos seis módulos

Este material reúne os conceitos trabalhados nas aulas e os aprendizados das correções dos exercícios. O objetivo é servir como referência para o desenvolvimento em PHP puro, antes de avançar para PHP Web, CRUD com PostgreSQL, orientação a objetos e mini e-commerce.

## Sumário

1.  [Ambiente, execução e sintaxe](#01--ambiente-execução-e-sintaxe)
2.  [Variáveis, constantes, tipos e operadores](#02--variáveis-constantes-tipos-e-operadores)
3.  [Arrays](#03--arrays)
4.  [Estruturas de controle](#04--estruturas-de-controle)
5.  [Funções e tipagem](#05--funções-e-tipagem)
6.  [Strings e funções nativas](#06--strings-e-funções-nativas)
7.  [Exemplo integrado](#07--exemplo-integrado)
8.  [Lembretes das correções](#08--lembretes-das-correções)
9.  [Segurança Web](#09--segurança-web)
10. [Próximas etapas](#10--próximas-etapas)

## 01 --- Ambiente, execução e sintaxe

PHP é executado no servidor. Em uma aplicação Web, o navegador envia uma requisição HTTP, o servidor executa o PHP e devolve uma resposta (HTML, JSON etc.). O navegador não recebe normalmente o código-fonte PHP. Também podemos executar scripts diretamente no terminal, sem servidor Web ou banco de dados.

### Ambiente e comandos

Ambiente utilizado nos estudos: Windows, PHP 8.x, XAMPP e editor de código. PostgreSQL será utilizado nos projetos posteriores.

``` bash
php -v
php -m
php --ini
php -m | findstr mbstring
php exercicio01.php
php -S localhost:8000 -t public
```

  ----------------------------------------------------------------------------------------
  Comando                             Finalidade
  ----------------------------------- ----------------------------------------------------
  `php -v`                            Verificar a versão

  `php -m`                            Listar extensões carregadas

  `php --ini`                         Identificar o arquivo de configuração

  `php arquivo.php`                   Executar um script no terminal

  `php -S localhost:8000 -t public`   Servidor local de desenvolvimento com raiz pública
  ----------------------------------------------------------------------------------------

Se o comando PHP não for reconhecido no Windows, verifique o PATH (por exemplo, `C:\xampp\php`). O servidor embutido não é destinado à produção. Extensões importantes: `mbstring` para UTF-8, `PDO` e `pdo_pgsql` para PostgreSQL, `openssl` e `curl` para usos posteriores.

### Sintaxe e saída

``` php
<?php
// Comentário de uma linha
/* Comentário de várias linhas */
$nome = "Garrafa";
$preco = 50.00;
$quantidade = 25;
$total = $preco * $quantidade;

echo "Produto: $nome" . PHP_EOL;
echo "Total: R$ " . number_format($total, 2, ",", ".") . PHP_EOL;
var_dump($preco, $quantidade);
```

-   `echo`: exibe conteúdo; `print`: exibe uma expressão e retorna 1.
-   `print_r()`: representação legível de arrays e outros valores.
-   `var_dump()`: mostra tipo e valor, útil na depuração.
-   `PHP_EOL`: quebra de linha adequada ao ambiente; no HTML, espaços e quebras comuns podem ser colapsados pelo navegador.
-   Em arquivos exclusivamente PHP, omita a tag final `?>` para evitar saída acidental.

PHP também pode ser incorporado ao HTML:

``` php
<h1><?= htmlspecialchars($nome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
```

## 02 --- Variáveis, constantes, tipos e operadores

PHP possui tipagem dinâmica: uma variável pode receber valores de tipos diferentes ao longo da execução. Variáveis começam com `$` e seus nomes diferenciam maiúsculas e minúsculas. Adotamos camelCase para variáveis e funções.

  Tipo       Exemplo
  ---------- -----------------------------------------
  string     `"Mouse"`
  int        `15`
  float      `120.50`
  bool       `true`
  null       `null`
  array      `[1, 2]`
  object     Instância de classe
  resource   Recurso externo, como um arquivo aberto

``` php
const DESCONTO_PERCENTUAL = 10;
define('NOME_SISTEMA', 'Estudos PHP');
$preco = '120.00';
$quantidade = '3';
// Conversões seguras aqui porque os valores são conhecidos.
$preco = (float) $preco;
$quantidade = (int) $quantidade;
$subtotal = $preco * $quantidade;
$total = $subtotal * (1 - DESCONTO_PERCENTUAL / 100);
echo "Total: R$ " . number_format($total, 2, ',', '.'); // 324,00
```

`const` declara constantes; `define()` permite defini-las durante a execução. Use nomes em UPPER_SNAKE_CASE. Para dados externos, valide antes de converter. Valores float são suficientes para estes exercícios, mas não garantem precisão monetária exata; nos projetos, estudar centavos inteiros e DECIMAL/NUMERIC no banco.

### Strings e operadores

``` php
$nome = 'Mouse';
echo '$nome';     // $nome literal
echo "$nome";     // Mouse
echo "{$nome} Gamer\n";
echo 'Produto: ' . $nome;
```

  Categoria               Operadores
  ----------------------- ------------------------------------------------
  Aritméticos             `+`, `-`, `*`, `/`, `%`, `**`
  Atribuição              `=`, `+=`, `-=`, `*=`, `/=`, `.=`
  Comparação              `==`, `===`, `!=`, `!==`, `<`, `>`, `<=`, `>=`
  Lógicos                 `&&`, `\|\|`, `!`
  Incremento/decremento   `++`, `--`
  Concatenação            `.`
  Ternário                `condição ? valor1 : valor2`
  Coalescência nula       `??`

``` php
var_dump(3 == '3');  // true: comparação com coerção
var_dump(3 === '3'); // false: tipos diferentes
$descricao = null;
$texto = $descricao ?? 'Sem descrição';
```

  Valor   isset()   empty()
  ------- --------- ---------
  null    false     true
  0       true      true
  "0"     true      true
  ""      true      true
  " "     true      false
  \[\]    true      true

`isset()` verifica existência e valor não nulo; `??` usa o valor alternativo se a variável/chave não existir ou for nula. `empty()` não é uma validação universal de campos obrigatórios.

## 03 --- Arrays

Arrays PHP são mapas ordenados que aceitam chaves inteiras e strings. Podem representar listas, registros associativos e coleções de registros.

``` php
$nomes = ['Mouse', 'Teclado'];
$nomes[] = 'Monitor';
$nomes[0] = 'Mouse Gamer';
unset($nomes[1]); // não reorganiza as chaves
$nomes = array_values($nomes);

$produto = ['id' => 1, 'nome' => 'Mouse', 'descricao' => null];
echo $produto['nome'];
var_dump(isset($produto['descricao'])); // false
var_dump(array_key_exists('descricao', $produto)); // true
```

### Arrays multidimensionais

``` php
$produtos = [
    ['id' => 1, 'nome' => 'Mouse', 'preco' => 110.0, 'quantidade' => 15],
    ['id' => 2, 'nome' => 'Teclado', 'preco' => 250.0, 'quantidade' => 8],
    ['id' => 4, 'nome' => 'Headset', 'preco' => 150.0, 'quantidade' => 8]
];
$totalEstoque = 0;
foreach ($produtos as $indice => $produto) {
    echo "{$produto['nome']}" . PHP_EOL;
    $totalEstoque += $produto['preco'] * $produto['quantidade'];
}
echo count($produtos); // 3
echo array_sum(array_column($produtos, 'quantidade')); // 31
// Valor total: R$ 4.850,00
```

  --------------------------------------------------------------------------------------
  Função                                Uso
  ------------------------------------- ------------------------------------------------
  `count()`                             Quantidade de elementos

  `array_push()` / `[]`                 Adicionar ao final

  `array_pop()`                         Remover último elemento

  `array_shift()` / `array_unshift()`   Remover/adicionar no início

  `array_values()`                      Reindexar valores

  `array_keys()`                        Obter chaves

  `array_key_exists()`                  Verificar chave, inclusive com valor null

  `in_array($valor, $lista, true)`      Buscar valor com comparação estrita

  `array_column()`                      Extrair uma coluna de registros

  `array_sum()`                         Somar valores

  `sort()` / `rsort()`                  Ordenar valores e reindexar

  `array_unique()`                      Remover valores repetidos (preserva chaves)

  `max()` / `min()`                     Maior/menor valor; verificar array vazio antes
  --------------------------------------------------------------------------------------

### Referências em foreach

``` php
foreach ($produtos as &$produto) {
    $produto['quantidade'] += 1;
}
unset($produto); // rompe a referência ao último elemento
```

Use referência somente quando desejar alterar a coleção. Para exibir uma descrição padrão, prefira uma variável local em vez de substituir o dado nulo original.

## 04 --- Estruturas de controle

``` php
if ($quantidade === 0) {
    echo 'Indisponível';
} elseif ($quantidade <= 5) {
    echo 'Estoque baixo';
} else {
    echo 'Disponível';
}
```

`switch` usa comparação não estrita e pode executar casos seguintes sem `break`. `match` (PHP 8) usa comparação estrita, retorna um valor e não possui fall-through. Sem correspondência ou `default`, lança `UnhandledMatchError`.

``` php
$status = match (true) {
    $quantidade < 0 => 'Valor inválido',
    $quantidade === 0 => 'Indisponível',
    $quantidade <= 5 => 'Estoque baixo',
    default => 'Disponível'
};
```

A ordem das condições importa: o primeiro braço correspondente é escolhido.

  Estrutura      Aplicação
  -------------- -------------------------------------------
  `for`          Repetição com contador
  `while`        Repete enquanto a condição for verdadeira
  `do...while`   Executa ao menos uma vez
  `foreach`      Percorre elementos de uma coleção
  `break`        Interrompe o laço
  `continue`     Pula para a próxima iteração

``` php
for ($i = 0; $i < 3; $i++) { echo $i; }
$i = 0;
while ($i < 3) { echo $i++; }
$i = 0;
do { echo $i++; } while ($i < 3);

foreach ($produtos as $produto) {
    if ($produto['quantidade'] <= 0) {
        continue;
    }
    echo $produto['nome'] . PHP_EOL;
}
```

Sintaxe alternativa para HTML:

``` php
<?php foreach ($produtos as $produto): ?>
    <p><?= htmlspecialchars($produto['nome'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
<?php endforeach; ?>
```

Também existem `if:`, `elseif:`, `else:` e `endif;`.

## 05 --- Funções e tipagem

Funções permitem encapsular responsabilidades e reutilizar comportamentos. Parâmetros recebem dados; `return` devolve resultados e encerra a função. `void` indica ausência de valor retornado; `?int` permite inteiro ou null.

``` php
<?php
declare(strict_types=1);

function calcularTotal(float $preco, int $quantidade = 1): float
{
    return $preco * $quantidade;
}

function buscarProdutoIndice(array $produtos, int $id): ?int
{
    foreach ($produtos as $indice => $produto) {
        if ($produto['id'] === $id) {
            return $indice;
        }
    }
    return null;
}
```

`strict_types=1` deve estar no início do arquivo e reduz coerções automáticas de tipos escalares nas chamadas feitas a partir dele; não valida o conteúdo interno de arrays. Um `int` pode ser aceito onde se espera `float`.

### Passagem por valor e referência

``` php
function baixarEstoque(array &$produtos, int $indice, int $quantidade): void
{
    $produtos[$indice]['quantidade'] -= $quantidade;
}
```

O `&` permite modificar o array do chamador. Sem ele, alterações locais em arrays não são propagadas. O PHP utiliza copy-on-write para arrays. Não use referências sem necessidade.

### Validação e early return

``` php
function validarVenda(array $produto, int $quantidade): array
{
    if ($quantidade <= 0) {
        return ['sucesso' => false, 'mensagem' => 'Quantidade inválida'];
    }
    if ($produto['quantidade'] < $quantidade) {
        return ['sucesso' => false, 'mensagem' => 'Estoque insuficiente'];
    }
    return ['sucesso' => true, 'mensagem' => 'Venda válida'];
}
```

Fluxo recomendado: buscar índice → verificar `=== null` → obter somente o produto selecionado → validar → atualizar estoque original → retornar resultado → exibir. Não pesquisar a mesma coleção novamente sem necessidade. Funções de apresentação devem receber resultados, não executar vendas ou cadastros.

## 06 --- Strings e funções nativas

### Normalização e UTF-8

  --------------------------------------------------------------------------------------------------
  Função                                 Finalidade
  -------------------------------------- -----------------------------------------------------------
  `trim()`, `ltrim()`, `rtrim()`         Remover espaços e caracteres de controle das extremidades

  `strtolower()`, `strtoupper()`         Alterar caixa de letras ASCII

  `ucfirst()`, `ucwords()`               Capitalizar iniciais ASCII

  `strlen()`                             Comprimento em bytes

  `mb_strlen()`                          Comprimento em caracteres segundo a codificação

  `mb_strtolower()`, `mb_strtoupper()`   Alterar caixa com suporte multibyte

  `substr()`, `mb_substr()`              Extrair trecho por bytes ou caracteres
  --------------------------------------------------------------------------------------------------

``` php
$texto = 'Descrição';
echo strlen($texto); // 11 bytes em UTF-8
echo mb_strlen($texto, 'UTF-8'); // 9 caracteres
$descricao = trim($dados['descricao'] ?? '');
$descricao = $descricao === '' ? null : $descricao;
```

Evite alterar indiscriminadamente a capitalização de nomes como iPhone, USB-C e SSD. `trim()` não remove espaços internos nem todos os espaços Unicode.

### Pesquisa e extração

``` php
$nome = 'Mouse Gamer';
$termo = mb_strtolower(trim(' GAMER '), 'UTF-8');
var_dump(str_contains(mb_strtolower($nome, 'UTF-8'), $termo)); // true
var_dump(strpos($nome, 'Mouse')); // int(0)
var_dump(strpos($nome, 'Monitor')); // false
if (strpos($nome, 'Mouse') !== false) { echo 'Encontrado'; }
echo substr('PROD-2027-001', 5, 4); // 2027
```

`str_contains()`, `str_starts_with()` e `str_ends_with()` retornam booleanos e diferenciam maiúsculas de minúsculas. `strpos()` retorna posição em bytes ou false; `stripos()` ignora caixa ASCII. Para UTF-8, use `mb_strpos()` ou `mb_stripos()`.

### Substituição, separação e formatação

``` php
echo str_replace('Mouse', 'Teclado', 'Produto: Mouse');
$categorias = explode(',', 'Informática,Periféricos,Acessórios');
echo implode(', ', $categorias);
echo sprintf('PROD-%03d', 4); // PROD-004
echo number_format(150.0, 2, ',', '.'); // 150,00
```

`sprintf()` retorna a string formatada; `printf()` exibe diretamente. Marcadores: `%s` string, `%d` inteiro, `%.2f` decimal com duas casas, `%03d` inteiro com largura mínima 3 e zeros, `%%` porcentagem literal. `round()` arredonda números; `number_format()` retorna texto de apresentação.

### Heredoc, Nowdoc e templates

Heredoc (`<<<TEXTO`) interpola variáveis; Nowdoc (`<<<'TEXTO'`) preserva o texto literalmente. Ambos permitem múltiplas linhas.

``` php
$cliente = 'Empresa Exemplo';
$saudacao = <<<TEXTO
Olá, {$cliente}!
Seu atendimento foi registrado.
TEXTO;

$modelo = <<<'TEXTO'
Cliente: {cliente}
Servidor: {servidor}
Motivo: {motivo}
TEXTO;

$mensagem = strtr($modelo, [
    '{cliente}' => 'Empresa Exemplo',
    '{servidor}' => 'SRV-001',
    '{motivo}' => 'Lentidão no servidor'
]);
echo $mensagem;
```

Aplicação futura no Support Tools: modelos de atendimento armazenados separadamente dos valores preenchidos. `strtr()` com array associativo substitui marcadores sem reprocessar os valores inseridos. Marcadores ausentes permanecem no texto; validar os campos necessários antes de enviar. A substituição não fornece escape HTML nem validação de e-mail automaticamente.

### Validação de dados

``` php
$preco = filter_var('0.50', FILTER_VALIDATE_FLOAT);
$quantidade = filter_var('0', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0]
]);
if ($preco === false || !is_finite($preco) || $preco <= 0) {
    echo 'Preço inválido';
}
if ($quantidade === false) { echo 'Quantidade inválida'; }
```

  ---------------------------------------------------------------------------------------------------------------------------
  Função/filtro                       Uso
  ----------------------------------- ---------------------------------------------------------------------------------------
  `is_numeric()`                      Verifica número ou string numérica; não garante inteiro

  `FILTER_VALIDATE_INT`               Valida e retorna inteiro ou false

  `FILTER_VALIDATE_FLOAT`             Valida e retorna float ou false

  `FILTER_VALIDATE_EMAIL`             Verifica formato, não existência da caixa postal

  `FILTER_VALIDATE_URL`               Verifica formato de URL, não sua segurança

  `FILTER_VALIDATE_IP`                Valida endereço IP

  `FILTER_VALIDATE_BOOLEAN`           Interpreta booleanos; use `FILTER_NULL_ON_FAILURE` para distinguir inválidos de false
  ---------------------------------------------------------------------------------------------------------------------------

### Expressões regulares

``` php
$resultado = preg_match('/\APROD-[0-9]{3}\z/', 'PROD-001'); // 1
$telefone = preg_replace('/[^0-9]/', '', '(19) 99999-1234');
```

`preg_match()` retorna 1 para correspondência, 0 para ausência e false para erro. `^` e `$` são âncoras comuns; `\A` e `\z` delimitam estritamente o texto inteiro. `[0-9]` representa um dígito e `{3}` exige três ocorrências. `preg_replace()` substitui padrões; remover caracteres não equivale a validar o resultado. O padrão de três dígitos é apenas um exemplo, pois `sprintf('%03d', 1000)` produz quatro dígitos.

### JSON e entrada pelo terminal

``` php
$json = json_encode(['nome' => 'Mouse', 'preco' => 120.0],
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
$produto = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
$entrada = fgets(STDIN);
$termo = $entrada === false ? '' : trim($entrada);
```

`json_decode(..., true)` converte objetos JSON em arrays associativos. `JSON_THROW_ON_ERROR` permite tratar falhas explicitamente. `fgets()` retorna false em falha ou fim da entrada; STDIN é utilizado no terminal, não como substituto de requisições HTTP.

## 07 --- Exemplo integrado

Exemplo de referência inspirado no exercício 06. As funções assumem campos de formulário simulados como strings ou ausentes; no PHP Web será necessário verificar também o tipo das entradas externas (podem ser arrays).

``` php
<?php
declare(strict_types=1);

function normalizarDadosProduto(array $dados): array
{
    $descricao = trim($dados['descricao'] ?? '');
    return [
        'nome' => trim($dados['nome'] ?? ''),
        'descricao' => $descricao === '' ? null : $descricao,
        'categoria' => trim($dados['categoria'] ?? ''),
        'preco' => trim($dados['preco'] ?? ''),
        'quantidade' => trim($dados['quantidade'] ?? '')
    ];
}

function validarDadosProduto(array $dados, array $categorias): array
{
    $erros = [];
    $tamanho = mb_strlen($dados['nome'], 'UTF-8');
    if ($tamanho < 3 || $tamanho > 100) {
        $erros[] = 'Nome deve ter entre 3 e 100 caracteres.';
    }
    if (mb_strlen($dados['descricao'] ?? '', 'UTF-8') > 255) {
        $erros[] = 'Descrição muito longa.';
    }
    if (!in_array($dados['categoria'], $categorias, true)) {
        $erros[] = 'Categoria inválida.';
    }
    $preco = filter_var($dados['preco'], FILTER_VALIDATE_FLOAT);
    if ($preco === false || !is_finite($preco) || $preco <= 0) {
        $erros[] = 'Preço deve ser numérico e positivo.';
    }
    $quantidade = filter_var($dados['quantidade'], FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]);
    if ($quantidade === false) {
        $erros[] = 'Quantidade deve ser inteira e não negativa.';
    }
    return ['sucesso' => $erros === [], 'erros' => $erros];
}

function gerarCodigoProduto(int $id): string
{
    return sprintf('PROD-%03d', $id);
}

function cadastrarProduto(array &$produtos, array $dados, array $categorias): array
{
    $dados = normalizarDadosProduto($dados);
    $validacao = validarDadosProduto($dados, $categorias);
    if (!$validacao['sucesso']) {
        return $validacao;
    }
    $ids = array_column($produtos, 'id');
    $id = $ids === [] ? 1 : max($ids) + 1;
    $novo = [
        'id' => $id,
        'codigo' => gerarCodigoProduto($id),
        'nome' => $dados['nome'],
        'descricao' => $dados['descricao'],
        'categoria' => $dados['categoria'],
        'preco' => (float) $dados['preco'],
        'quantidade' => (int) $dados['quantidade']
    ];
    $produtos[] = $novo;
    return ['sucesso' => true, 'erros' => [], 'produto' => $novo];
}

function pesquisarProdutos(array $produtos, string $termo = ''): array
{
    $termo = mb_strtolower(trim($termo), 'UTF-8');
    $encontrados = [];
    foreach ($produtos as $produto) {
        $nome = mb_strtolower($produto['nome'], 'UTF-8');
        $descricao = mb_strtolower($produto['descricao'] ?? '', 'UTF-8');
        if ($termo === '' || str_contains($nome, $termo)
            || str_contains($descricao, $termo)) {
            $encontrados[] = $produto;
        }
    }
    return [
        'listaProdutos' => $encontrados,
        'qtdeProdutos' => count($encontrados),
        'encontrado' => $encontrados !== []
    ];
}

function gerarResumoProduto(array $produto): string
{
    $modelo = <<<'TEXTO'
Código: {codigo}
Produto: {nome}
Descrição: {descricao}
Categoria: {categoria}
Preço: R$ {preco}
Estoque: {quantidade} unidades
TEXTO;
    return strtr($modelo, [
        '{codigo}' => $produto['codigo'],
        '{nome}' => $produto['nome'],
        '{descricao}' => $produto['descricao'] ?? 'Sem descrição',
        '{categoria}' => $produto['categoria'],
        '{preco}' => number_format($produto['preco'], 2, ',', '.'),
        '{quantidade}' => (string) $produto['quantidade']
    ]);
}

$produtos = [];
$resultado = cadastrarProduto($produtos, [
    'nome' => '  Headset Gamer  ',
    'descricao' => 'Headset com microfone integrado',
    'categoria' => 'Periféricos',
    'preco' => '150.00',
    'quantidade' => '8'
], ['Informática', 'Periféricos', 'Acessórios']);

// Apresentação separada do processamento.
if ($resultado['sucesso']) {
    echo gerarResumoProduto($resultado['produto']) . PHP_EOL;
} else {
    echo implode(PHP_EOL, $resultado['erros']);
}
$pesquisa = pesquisarProdutos($produtos, 'GAMER');
echo 'Encontrados: ' . $pesquisa['qtdeProdutos'] . PHP_EOL;
```

A geração de ID por máximo + 1 é apenas didática: pode reutilizar o maior ID excluído e não é adequada para concorrência. No PostgreSQL, utilizar identidade gerada pelo banco. Os preços em float são uma simplificação do exercício.

## 08 --- Lembretes das correções

### O foreach percorre a coleção inteira! (Exercício 05)

O erro observado foi validar o estoque de todos os produtos, mesmo quando a venda se referia somente ao Headset. Ao chegar ao Monitor (ID 3, estoque zero), a função rejeitava indevidamente a venda.

``` php
// Incorreto: verifica produtos que não participam da venda.
foreach ($produtos as $produto) {
    if ($produto['quantidade'] < $quantidade) {
        return false;
    }
}
```

Uma correção possível é ignorar IDs diferentes com `continue`. A solução preferida na refatoração foi pesquisar uma única vez, verificar se o índice existe e passar somente o produto selecionado para `validarVenda()`. Assim, a validação não precisa percorrer a coleção novamente.

### Outros aprendizados

  -----------------------------------------------------------------------------------------------------------------------------------
  Problema                               Solução
  -------------------------------------- --------------------------------------------------------------------------------------------
  Índice 0 tratado como erro             Comparar `=== null` quando a busca retorna null em falha

  Estoque atualizado apenas localmente   Passar array por referência na função de venda; chamar processamento no programa principal

  Referência persistente após foreach    `unset($produto)` após laço por referência

  Descrição só com espaços               Aplicar trim antes de comparar com `''`

  Descrição ou busca `"0"` perdida       Evitar empty para esse caso; usar comparação estrita

  Quantidade `"2.5"` aceita como 2       Validar o valor original antes do cast

  Quantidade zero rejeitada              Comparar retorno de filter_var com `=== false`

  Preço 0,50 rejeitado                   Validar número finito e maior que zero, não mínimo 1

  Mensagens duplicadas no mesmo campo    Usar if/elseif ou uma condição combinada

  max(\[\]) lança ValueError             Tratar coleção vazia antes

  ID confundido com índice               Retornar registro cadastrado ou pesquisar pelo ID

  Pesquisa encontra nome e descrição     Adicionar o registro uma única vez usando OR

  Contador manual inconsistente          Utilizar count na coleção resultante

  Chaves de retorno imprevisíveis        Manter estrutura de retorno consistente, especialmente na pesquisa

  Função exibir realiza cadastro         Separar processamento e apresentação

  fgets retorna false                    Verificar estritamente antes de aplicar trim
  -----------------------------------------------------------------------------------------------------------------------------------

### Cenários de regressão

  --------------------------------------------------------------------------------------
  Cenário                                       Esperado
  --------------------------------------------- ----------------------------------------
  Venda ID 4, quantidade 3, estoque inicial 8   R\$ 450,00; estoque 5

  Venda ID inexistente                          Erro; nenhum estoque alterado

  Venda quantidade zero/negativa                Erro; nenhum estoque alterado

  Venda acima do estoque                        Erro; nenhum estoque alterado

  Venda de todas as unidades                    Estoque zero, indisponível

  Cadastro nome vazio ou com 2 caracteres       Rejeitar

  Cadastro descrição maior que 255 caracteres   Rejeitar

  Preço abc, negativo ou zero                   Rejeitar

  Preço 0.50                                    Aceitar

  Quantidade 2.5, -3 ou abc                     Rejeitar

  Quantidade 0                                  Aceitar

  Descrição apenas espaços                      Armazenar null

  Descrição "0"                                 Preservar texto

  Categoria fora da lista                       Rejeitar

  Nome, preço e categoria inválidos             Apresentar os três erros

  Coleção vazia no cadastro                     ID 1

  IDs 1, 5, 10                                  Novo ID 11; exibir registro correto

  Busca mouse no nome e descrição               Um único resultado

  Busca GAMER após cadastro do Headset          Mouse e Headset, sem duplicatas

  Busca vazia                                   Todos os produtos

  Busca "0"                                     Somente registros correspondentes

  Busca sem correspondência ou coleção vazia    Lista vazia, total 0, encontrado false
  --------------------------------------------------------------------------------------

Reinicie os dados de cada cenário para evitar interferência entre testes. Em falhas de cadastro, verifique também que a coleção permaneceu inalterada.

## 09 --- Segurança Web

Introdução estudada no módulo 06 e roteiro para as próximas etapas. Segurança não é uma única função: cada proteção atende a uma ameaça e contexto diferente.

### XSS e escape de saída

``` php
$nome = "<script>alert('Teste');</script>";
echo htmlspecialchars($nome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
```

Em conteúdo textual HTML e atributos devidamente delimitados por aspas, esse escape impede que caracteres especiais sejam interpretados como marcação. Não é proteção universal para contextos JavaScript, CSS ou URLs. Preserve o dado original e escape na apresentação. Não use htmlspecialchars como proteção contra SQL Injection.

  ------------------------------------------------------------------------------------------------------------------------
  Conceito                            Aplicação futura
  ----------------------------------- ------------------------------------------------------------------------------------
  Validação no servidor               Verificar tipos, limites e regras, independentemente do HTML

  Allowlist                           Restringir categorias, status e opções permitidas

  SQL Injection                       PDO com prepared statements e parâmetros; allowlist para identificadores dinâmicos

  CSRF                                Tokens verificados no servidor em operações que alteram estado

  Credenciais                         Variáveis de ambiente, .env fora da raiz pública e do Git

  Senhas                              password_hash e password_verify; nunca armazenar texto puro

  Sessões                             Cookies seguros, HttpOnly, SameSite, regeneração de ID após login

  Autorização e IDOR                  Verificar permissão sobre cada recurso no servidor

  Erros                               Não expor stack traces ou segredos em produção

  Templates                           Validar campos e aplicar escape conforme o destino (texto ou HTML)
  ------------------------------------------------------------------------------------------------------------------------

Esses tópicos serão aprofundados nos projetos; esta seção não representa uma implementação completa de segurança. Realizar testes somente em ambientes próprios ou autorizados.

## 10 --- Próximas etapas

-   [x] Módulo 01 --- Ambiente e sintaxe
-   [x] Módulo 02 --- Variáveis e operadores
-   [x] Módulo 03 --- Arrays
-   [x] Módulo 04 --- Estruturas de controle
-   [x] Módulo 05 --- Funções e tipagem
-   [x] Módulo 06 --- Strings e funções nativas
-   [ ] Etapa 02 --- PHP Web: HTML, HTTP, GET/POST, superglobais, formulários, include/require e redirecionamentos
-   [ ] Etapa 03 --- CRUD de produtos: PDO e PostgreSQL
-   [ ] Etapa 04 --- Refatoração: orientação a objetos, Models, Services, Repositories, namespaces e Composer
-   [ ] Etapa 05 --- Mini e-commerce: autenticação, sessões, catálogo, carrinho e pedidos simulados

Aplicação posterior: Support Tools, com templates de chamados, padronização de atendimentos e envio de e-mails. O mecanismo de `strtr()` estudado nesta etapa será uma base para o futuro TemplateService.

------------------------------------------------------------------------

Material de revisão das aulas e correções. A conclusão dos exercícios considera os testes relatados pelo estudante. Os exemplos são referências didáticas, não código de produção nem reprodução da versão final do exercício entregue.
