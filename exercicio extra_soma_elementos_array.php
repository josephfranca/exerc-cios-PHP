<?php
    //Escreva uma função chamada somaElementos que recebe um array de números como parâmetro.
    //A função deve retornar retornar a soma de todos os elemantos do array
    //Considere que o array sempre terá pelo menos um elemanto
    
     $arr = [1,2,3,4,5];
  
    
    function somaElementos($arr){
         $cont = 0;
      for($i=0;$i < count($arr); $i++){
          $cont += $arr[$i];
      }
       return $cont;
    }
    
    echo somaElementos($arr);

