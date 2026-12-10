<?php
//Crie um array com os valores: batata, maça, pera,feijão,arroz
//Remova pera e feijão

$arr = ["batata", "maçã","pera","feijão","arroz"];

print_r($arr);
echo "\n";

$removidoIndiciePrimeiro = array_splice($arr, 2,2);


print_r($removidoIndiciePrimeiro);
