<?php
// Aqui vai código PHP

// Para criar variáveis usamos o $ junto com o nome que queremos dar a variável
// O PHP é fracamente tipado, não precisamos declarar um tipo.
$nome = "Karen";




echo "<h1 style='color:red;'>Olá, mundo!</h1>";
echo "Nome: " . $nome; // O ponto faz a concatenação (junção) de textos e variáveis 

// Para variáveis de números, só não colocar aspas
$anoNascimento = 1994;
// Cálculos no PHP funcionam igual a todas as linguagens de programação
$idade = 2025 - $anoNascimento;
echo "<br> Idade: " . $idade;

// O PHP permite injetar variáveis dentro de textos com aspas duplas
echo "<p>Meu nome é $nome, nasci em $anoNascimento e tenho $idade anos.</p>";

?>
<!-- Aqui vai código HTML -->