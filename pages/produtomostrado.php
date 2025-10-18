<?php
$filial = $_POST['filial'];
$produto = $_POST['produto'];

// Todos os produtos com estoque em todas as filiais
$produtos = [
    "Juca Cola 2L"     => [100, 40, 21 ],
    "Suco Verde"       => [20, 50, 80 ],
    "Biscoito Max"     => [15, 10, 60 ],
    "Arroz Bom"        => [90, 20, 25 ],
    "Feijão Top"       => [45, 35, 10 ],
    "Suco de Laranja"  => [20, 50, 80 ],
    "Suco de Goiaba"   => [15, 10, 60 ],
    "Macarrão"         => [90, 20, 25 ],
    "Juca Cola"        => [150, 70, 50 ],
    "Guaraná"          => [70, 0, 50 ],
    "Bala"             => [300, 0, 9 ],
    "Pirulito"         => [50, 80,  5],
    "Chiclete"         => [100,  0, 0]
];

// Verifica se o produto existe
if (!isset($produtos[$produto])) exit("Produto não encontrado.");

// Quantidade na filial escolhida
$qtdFilial = $produtos[$produto][$filial-1];

// Soma total em todas as filiais
$total = array_sum($produtos[$produto]);

// Mostrar informações
echo "<h1>Filial 0$filial</h1>";
echo "<h2>Produto: $produto</h2>";
echo "Quantidade na filial: <strong>$qtdFilial</strong><br>";
echo "Total em todas as filiais: <strong>$total</strong><br>";

// Estoque baixo
if ($qtdFilial < 30) echo "<p style='color:red;'>⚠ Estoque Baixo nesta filial!</p>";

echo "<br><a href='filial.php?filial=$filial'>Voltar à filial  <form action='produtomostrado.php' method='post'></a> | ";
echo "<a href='index.html'>Voltar à página inicial</a>";
?>
