<?php
$filial = $_POST['filial'] ;

if ($filial == 1) {
    # code...


$produtos = [
    "Juca Cola 2L" => [100, 40, 21, 55, 70], //se nao dogitar o valor ,o array aparece numerico (1,2,3,4,5) 
    "Suco Verde"   => [20, 50, 80, 60, 25],
    "Biscoito Max" => [15, 10, 60, 75, 90],
    "Arroz Bom"    => [90, 20, 25, 40, 33],
    "Feijão Top"   => [45, 35, 10, 50, 22]
];

echo "<h1>Filial 0$filial</h1>";
echo "<form action='produtomostrado.php' method='post'>";
echo "<input type='hidden' name='filial' value='$filial'>";
echo "<h3>Escolha um produto:</h3>";

foreach ($produtos as $nome => $estoques) {
    echo "<label><input type='radio' name='produto' value='$nome'> $nome</label><br>";
}

echo "<br><button type='submit'>Ver detalhes</button>";
echo "</form>";
echo "<br><a href='index.html'>Voltar à página inicial</a>";
}



if ($filial == 2) {

    $produtos = [
    "Juca Cola 2L" => [100, 40, 21, 55, 70], //se nao dogitar o valor ,o array aparece numerico (1,2,3,4,5) 
    "Suco de Laranja"   => [20, 50, 80, 60, 25],
    "Suco de goiaba" => [15, 10, 60, 75, 90],
    "Macarrão "    => [90, 20, 25, 40, 33],
    "Feijão Top"   => [45, 35, 10, 50, 22]
];

echo "<h1>Filial 0$filial</h1>";
echo "<form action='produtomostrado.php' method='post'>";
echo "<input type='hidden' name='filial' value='$filial'>";
echo "<h3>Escolha um produto:</h3>";

foreach ($produtos as $nome => $estoques) {
    echo "<label><input type='radio' name='produto' value='$nome'> $nome</label><br>";
}

echo "<br><button type='submit'>Ver detalhes</button>";
echo "</form>";
echo "<br><a href='index.html'>Voltar à página inicial</a>";

} 

else if ($filial == 3) {

$produtos = [

"Juca Cola" => [150],
"Guaraná"  => [70, 50] ,
"Bala" => [300],
"Pirulito" => [50],
"Chiclete" => [100,]
];

echo "<h1>Filial $filial</h1>";
echo "<form action='produtomostrado.php' method='post'>";
echo "<input type='hidden' name='filial' value='$filial'>";
echo "<h3>Escolha um produto:</h3>";

foreach ($produtos as $nome => $estoques) {
    echo "<label><input type='radio' name='produto' value='$nome'> $nome</label><br>";
}

echo "<br><button type='submit'>Ver detalhes</button>";
echo "</form>";
echo "<br><a href='index.html'>Voltar à página inicial</a>";
;}




?>
