<?php
//Transforme a string "este item está em promoção";
//Em "Este item está em PROMOÇÂO";
//Obs: você pode separar as strings, mas não pode escrever manualmente


 $frase = "este item está em ";
 $finalFrase = "promoção";
 
 echo ucfirst($frase) . ucwords($finalFrase);
 