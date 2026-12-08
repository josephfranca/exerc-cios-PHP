<?php
 //Percorra a string: O rato roeu a roupa do rei de roma, a partir de um loop
 //imprima o número de letras "A" desta string
 
 $str = "O rato roeu a roupa do rei de roma";
$numeroA = 0;
 
    for($i = 0; $i < strlen($str); $i++){
       if($str[$i] == "a"){
           $numeroA += 1;
       }
    }
 echo $numeroA;