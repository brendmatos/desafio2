<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden; /* Para conter o box-shadow */
        }
        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }
        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        .exercicio:last-child {
            border-bottom: none;
        }
        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }
        .resultado strong {
            color: #004a99;
        }
        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }
        ul, ol {
            padding-left: 20px;
        }
    </style>
</head>

<body>


    <div class="container">
        <h1>Resultados dos Exercícios de PHP</h1>


        <?php
        // Bloco de código PHP começa aqui


        // ----------------------------------------------------
        // Exercício Exemplo: Quadrado de um número
        echo "<div class='exercicio'>";
        echo "<h3>Quadrado de um numero</h3>";
        $num1 = 15;
        $quad = pow($num1,2);
        echo "<p>Valor: <code>$num1</code></p>";
        echo "<div class='resultado'>O quadrado do numero é: <strong>$quad</strong></div>";
        echo "</div>";


     
        // ----------------------------------------------------
        // Exercício Exemplo: Par ou Impar
        echo "<div class='exercicio'>";
        echo "<h3>Par ou Impar</h3>";
        $numeroCheck = 5;
        echo "<p>Número: <code>$numeroCheck</code></p>";
        $resultadoCheck = "";
        if ($numeroCheck % 2 == 0) {
            $resultadoCheck = "Par";
         } else {
            $resultadoCheck = "Impar";
        }
        echo "<div class='resultado'>O número é: <strong>$resultadoCheck</strong></div>";
        echo "</div>";

// ----------------------------------------------------
// Exercício 1: Soma
echo "<div class='exercicio'>";
echo "<h3>1. Soma</h3>";
$num1 = 10;
$num2 = 20;
$soma = $num1 + $num2;
echo "<div class='resultado'>Soma: <strong>$soma</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 2: Média
echo "<div class='exercicio'>";
echo "<h3>2. Média</h3>";
$n1 = 8;
$n2 = 7;
$n3 = 9;
$media = ($n1 + $n2 + $n3) / 3;
echo "<div class='resultado'>Média: <strong>" . number_format($media, 2) . "</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 3: Metros para Centímetros
echo "<div class='exercicio'>";
echo "<h3>3. Metros para Centímetros</h3>";
$metros = 5;
$cm = $metros * 100;
echo "<div class='resultado'>$metros metros = <strong>$cm cm</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 4: Área do Retângulo
echo "<div class='exercicio'>";
echo "<h3>4. Área do Retângulo</h3>";
$base = 10;
$altura = 5;
$area = $base * $altura;
echo "<div class='resultado'>Área = <strong>$area</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 5: Positivo ou Negativo
echo "<div class='exercicio'>";
echo "<h3>5. Positivo ou Negativo</h3>";
$numero = -5;

if ($numero > 0) {
    $resultado = "Positivo";
} elseif ($numero < 0) {
    $resultado = "Negativo";
} else {
    $resultado = "Zero";
}

echo "<div class='resultado'><strong>$resultado</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 6: Maioridade
echo "<div class='exercicio'>";
echo "<h3>6. Maioridade</h3>";
$idade = 20;

if ($idade >= 18) {
    $resultado = "Maior de idade";
} else {
    $resultado = "Menor de idade";
}

echo "<div class='resultado'><strong>$resultado</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 7: Aprovação
echo "<div class='exercicio'>";
echo "<h3>7. Aprovação</h3>";
$mediaFinal = 7;

if ($mediaFinal >= 6) {
    $resultado = "Aprovado";
} else {
    $resultado = "Reprovado";
}

echo "<div class='resultado'><strong>$resultado</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 8: Maior de Dois
echo "<div class='exercicio'>";
echo "<h3>8. Maior de Dois</h3>";
$a = 25;
$b = 18;

$maior = ($a > $b) ? $a : $b;

echo "<div class='resultado'>Maior número: <strong>$maior</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 9: Dia da Semana
echo "<div class='exercicio'>";
echo "<h3>9. Dia da Semana</h3>";
$dia = 2;

switch ($dia) {
    case 1: $nomeDia = "Domingo"; break;
    case 2: $nomeDia = "Segunda-feira"; break;
    case 3: $nomeDia = "Terça-feira"; break;
    case 4: $nomeDia = "Quarta-feira"; break;
    case 5: $nomeDia = "Quinta-feira"; break;
    case 6: $nomeDia = "Sexta-feira"; break;
    case 7: $nomeDia = "Sábado"; break;
    default: $nomeDia = "Inválido";
}

echo "<div class='resultado'><strong>$nomeDia</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 10: Vogal ou Consoante
echo "<div class='exercicio'>";
echo "<h3>10. Vogal ou Consoante</h3>";
$letra = "A";

switch (strtolower($letra)) {
    case "a":
    case "e":
    case "i":
    case "o":
    case "u":
        $tipo = "Vogal";
        break;
    default:
        $tipo = "Consoante";
}

echo "<div class='resultado'><strong>$tipo</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 11: Status do Pedido
echo "<div class='exercicio'>";
echo "<h3>11. Status do Pedido</h3>";
$status = "enviado";

switch ($status) {
    case "aguardando":
        $msg = "Pedido aguardando.";
        break;
    case "em_preparacao":
        $msg = "Pedido em preparação.";
        break;
    case "enviado":
        $msg = "Pedido enviado.";
        break;
    case "concluido":
        $msg = "Pedido concluído.";
        break;
    default:
        $msg = "Status desconhecido.";
}

echo "<div class='resultado'><strong>$msg</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 12: Contagem 1-10
echo "<div class='exercicio'>";
echo "<h3>12. Contagem de 1 a 10</h3>";
echo "<div class='resultado'>";
for ($i = 1; $i <= 10; $i++) {
    echo "$i ";
}
echo "</div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 13: Pares de 1 a 20
echo "<div class='exercicio'>";
echo "<h3>13. Pares de 1 a 20</h3>";
echo "<div class='resultado'>";
for ($i = 2; $i <= 20; $i += 2) {
    echo "$i ";
}
echo "</div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 14: Tabuada
echo "<div class='exercicio'>";
echo "<h3>14. Tabuada do 7</h3>";
echo "<div class='resultado'>";

$numero = 7;

for ($i = 1; $i <= 10; $i++) {
    echo "$numero x $i = " . ($numero * $i) . "<br>";
}

echo "</div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 15: Contagem Regressiva
echo "<div class='exercicio'>";
echo "<h3>15. Contagem Regressiva</h3>";
echo "<div class='resultado'>";

$contador = 10;

while ($contador >= 1) {
    echo "$contador ";
    $contador--;
}

echo "</div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 16: Soma até 100
echo "<div class='exercicio'>";
echo "<h3>16. Soma de 1 até 100</h3>";

$soma = 0;
$i = 1;

while ($i <= 100) {
    $soma += $i;
    $i++;
}

echo "<div class='resultado'><strong>$soma</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 17: Sorteio Simples
echo "<div class='exercicio'>";
echo "<h3>17. Sorteio Simples</h3>";

$tentativas = 0;

do {
    $sorteio = rand(1,10);
    $tentativas++;
} while ($sorteio != 5);

echo "<div class='resultado'>Foram necessárias <strong>$tentativas</strong> tentativa(s).</div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 18: Lista de Frutas
echo "<div class='exercicio'>";
echo "<h3>18. Lista de Frutas</h3>";

$frutas = ["Maçã", "Banana", "Uva", "Laranja", "Morango"];

echo "<ul>";
foreach ($frutas as $fruta) {
    echo "<li>$fruta</li>";
}
echo "</ul>";

echo "</div>";

// ----------------------------------------------------
// Exercício 19: Soma de Array
echo "<div class='exercicio'>";
echo "<h3>19. Soma de Array</h3>";

$numeros = [10,20,30,40,50];
$soma = array_sum($numeros);

echo "<div class='resultado'>Soma = <strong>$soma</strong></div>";
echo "</div>";

// ----------------------------------------------------
// Exercício 20: Array Associativo
echo "<div class='exercicio'>";
echo "<h3>20. Array Associativo</h3>";

$aluno = [
    "nome" => "João",
    "idade" => 20,
    "curso" => "Informática"
];

echo "<div class='resultado'>";
echo "Nome: <strong>".$aluno["nome"]."</strong><br>";
echo "Idade: <strong>".$aluno["idade"]."</strong><br>";
echo "Curso: <strong>".$aluno["curso"]."</strong>";
echo "</div>";

echo "</div>";

?>
