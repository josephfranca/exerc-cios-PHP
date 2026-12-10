<?php
 //Crie um array multidimensional com 3 arrays que tem 4 elementos cada
 //Imprima todos os elementos de cada um dos arrays
 //Imprima também quando está mudando de array
 
 $arr = [
     [1,2,3,4], //Primeiro array
     [5,6,7,8], // Segundo array
     [9,10,11,12]
     ];
     
     for($i = 0; $i <count($arr); $i++){
          $indiciePrimeiro = $arr[$i];
        //  echo $indiciePrimeiro[$i] . "\n";
        echo "Mudando de array \n";
        for($j = 0; $j <count($indiciePrimeiro); $j++){
            // print_r($indiciePrimeiro[$j]) . "\n";
            echo  "$indiciePrimeiro[$j]\n";
        }
     }