<?php

 //Exercicio 36
 //Crie uma função que recebe um array de números
 //Crie um novo array que recolhe apenas números maiores que 7
 //Imprima esse array na tela

$arr = [];

for($i = 0; $i <=25; $i++){
    
    array_push($arr,$i);
}

function arrayMaiorQueSete($arr){
    $arrRetorno = [];
    
    for($j = 0; $j < count($arr);$j++){
        if($arr[$j] > 7){
            array_push($arrRetorno,$arr[$j]);
        }
    }
    
    return $arrRetorno;
}

$novoArray = arrayMaiorQueSete($arr);

print_r($novoArray);
