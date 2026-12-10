<?php
 //Crie um array com os seguintes valores: jaguar,3.0,azul,18,Teto solar, automatico
 //Chame este array de carro
 //Crie variáveis com base neste
 
 //$arr = ["José",22,"Analista de suporte"];
 
 $carro = ["Jaguar", 3.0, "Azul", 18, "Teto solar", "automatico"];
 
//   list($nome, $idade,$profissao) = $arr;
//   echo $nome . "\n";
//   echo $idade . "\n";
//   echo $profissao . "\n";

 list($marca,$motor,$cor,$rodaAro,$teto,$cambio) = $carro;
 
 echo $marca . "\n";
 echo $motor . "\n";
 echo $cor . "\n";
 echo $rodaAro . "\n";
 echo $teto . "\n";
 echo $cambio . "\n";