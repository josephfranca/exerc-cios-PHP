<?php
 //Exercicio 34
 //Criar uma função que verifica se o número é par ou impar
 //Imprima uma mensagem diferente avisando qual número é o que
 
 function verificaParimpar($num){
     if($num % 2 == 1){
         echo "O número $num é impar <br>";
     }else{
         echo "O número $num é par <br>";
     } 
 }
 
 verificaParimpar(1);
 verificaParimpar(2);
 