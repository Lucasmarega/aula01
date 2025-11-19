
<?php

    echo "<h1>Olá mundo<H1>";

    $nome = "Lucas";
    $escola = "Senac";
    $ano = 2025;

    
    
    echo "olá $nome! Bem-vindo ao $escola - turma $ano.<br>";

    $v1 = 2;
    $v2 = 3;

    echo "A soma de " . $v1 . "+" . $v2 . " = " . ($v1 + $v2);

    $carros = array(
        "Palio",
        "Gol",
        "Jetta",
        "Ferrari",
    );

    $n1 = 1;
    $n2 = 1;

    echo "<br>";
    var_dump($n1);
    var_dump($n2);

    if($n1 == $n2){
        echo "iguais";
    } else {
        echo "diferente";
        
    }