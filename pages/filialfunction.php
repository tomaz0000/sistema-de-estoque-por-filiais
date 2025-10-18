<?php
function mostrarProdutosPorFilial($filial) {
    $produtosPorFilial = [
        1 => [
            "Juca Cola 2L" => [100, 40, 21],
            "Suco Verde"   => [20, 50, 80],
            "Biscoito Max" => [15, 10, 60],
            "Arroz Bom"    => [90, 20, 25],
            "Feijão Top"   => [45, 35, 10]
        ],
        2 => [
            "Juca Cola 2L"     => [100, 40, 21],
            "Suco de Laranja"  => [20, 50, 80],
            "Suco de Goiaba"   => [15, 10, 60],
            "Macarrão"         => [90, 20, 25],
            "Feijão Top"       => [45, 35, 10]
        ],
        3 => [
            "Juca Cola" => [150],
            "Guaraná"   => [70],
            "Bala"      => [300],
            "Pirulito"  => [50],
            "Chiclete"  => [100]
        ]
    ];

    if (!isset($produtosPorFilial[$filial])) {
        echo "<h2>Filial inválida!</h2>";
        return;
    }

    $produtos = $produtosPorFilial[$filial];

    echo "<h1>Filial 0$filial</h1>";
    echo "<form action='produtomostradofunction.php' method='post'>";
    echo "<input type='hidden' name='filial' value='$filial'>";
    echo "<h3>Escolha um produto:</h3>";

    foreach ($produtos as $nome => $estoques) {
        echo "<label><input type='radio' name='produto' value='$nome'> $nome</label><br>";
    }

    echo "<br><button type='submit'>Ver detalhes</button>";
    echo "</form>";
    echo "<br><a href='index.html'>Voltar à página inicial</a>";
}

$filial = $_POST['filial'] ?? null;
if ($filial) {
    mostrarProdutosPorFilial($filial);
}
?>
