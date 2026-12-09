<?php
 //Na frase "Cadê o meu queijo? Ele estava aqui em cima"
 //Resgate apenas a palavra queijo
 
 $frase = "Cadê o meu queijo? ele estava aqui em cima";
 
 //Variavel, indice da onde começa a palavra que você quer extrair e por fim até onde quer extrair
  $queijo = substr($frase, 11, 7);
  
  echo $queijo;
