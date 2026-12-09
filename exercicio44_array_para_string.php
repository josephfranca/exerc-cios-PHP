<?php
 //Converta o seguinte array para uma string
 // ["O", "PHP","é","muito","legal"]
 
  $frase = ["O", "PHP","é","muito","legal"];
  
 $fraseString =  implode(" ", $frase);
 
 echo $fraseString;