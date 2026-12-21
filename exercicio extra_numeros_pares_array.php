<?php
    //Escreva uma função chamada encontrarPares que recebe um array de números inteiros como parâmetro
    //A função deve retornar um novo array contendo apenas números pares presentes no array original
    //Considere que o array sempre terá pelo menos um elemento
    
    $arr = [1,2,3,4,5,6,7,8,9,10];
    
    function encontrarPares($arr){
        $paresArray = [];
        for($i = 0; $i <count($arr); $i++){
            if($arr[$i] % 2 === 0){
                $paresArray [] = $arr[$i];
               
            }
        }
           return $paresArray;
    }
    
   print_r(encontrarPares($arr));
