<?php
// Aqui vai código PHP

//obs.  variavel 1ºminuscula  - guarda coisas p usar dps 
// metodo/função tem parentes (.....) - bloco de coisas que faz uma coisa  - se tem movimento é função (verbo) 
// classe 1º maiuscula - é um molde 
// echo não tem parentes mas é uma função 

//Para criar variáveis usamos $ junto com o nome que queremos dar a variável
// O PHP é fracamente tipado, não precisamos declarar um tipo.
$nome ="Jaque";

echo "<h1 style='color:red;'>Olá Mundo!</h1>";
echo "Nome: " . $nome; //o Ponto faz a concatenação (junção) de textos e variáveis

// Para variáveis de núemros, só não colcoar aspas 
$anoNascimento = 1990;
// Calculo no PHP funcionam igual a todas as linguagens de programação
$idade = 2025 - $anoNascimento;
echo "<br> Idade:" . $idade;

// O PHP permite injetar variáveis dento de textos com aspas duplas
echo "<p> Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos.</p>";

echo gettype($idade); //gettyoe() mostra o tipo da variável

echo "<br>"; //muda de linha 

var_dump($idade);
echo "<br>";
var_dump(is_float($idade)); //é uma pergunta é um numero com .
echo "<br>";
var_dump(is_int($idade));  // é uma pergunta é um numero inteiro
echo "<br>";
var_dump(is_string($idade)); // é uma pergunta é um texto 

$numeroComoTexto ="1234"; //se ta escrito texto não é numero
$numeroConvertido =(float)$numeroComoTexto;
echo $numeroConvertido; //1234.0
?>
<!--Aqui vai código HTML-->
