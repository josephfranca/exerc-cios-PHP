<?php
//Crie um array com a função range de 10 a 45
//Imprima todos os números com uma soma de 6 (indice + 6, pelo que entendi do enunciado)
//Se passar de 30 a soma, imprima também que o número é muito alto

 $arr = range(10,45);

 
 for($i = 0; $i <count($arr); $i++){
     $arr [$i] += 6;
     
     if($arr[$i] > 30){
         echo $arr[$i] . " número muito alto";
     }
 }
 
 print_r($arr);
 