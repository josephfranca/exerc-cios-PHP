<?php

//Array associativo, chave (nome) e valor (José)
 $Jose = [
    'nome' => 'José',
    'idade' => 22,
    'profissao' => 'Analista de TI'
     ];
     
      $gabriela = [
    'nome' => 'Gabriela',
    'idade' => 21,
    'profissao' => 'Analista de RH'
     ];
     
     //Usando o foreach, primeiro o array, depois uma variavel que vai ser usada para salvar chave e valor
     //Por fim value, variavel onde vai ser armazenada chave e valor.
     foreach ($Jose as $carc => $value){
         echo "$carc => $value"; 
     }
     
      foreach ($gabriela as $carc => $value){
         echo "$carc => $value"; 
     }