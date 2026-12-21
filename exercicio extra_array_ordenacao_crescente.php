<?php
    //Implemente uma função chamada ordenarNumeros que recebe um array de números como parâmetro.
    //A função deve ordenar os números em ordem crescente
    //Retorne o array de números ordenado
    
    $arr = [2,5,3,6,7,12,38,762,662];
    
    function ordenarNumeros($arr){
        sort($arr);
        print_r($arr);
    }
ordenarNumeros($arr);