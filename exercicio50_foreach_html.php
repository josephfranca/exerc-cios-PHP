<?php

//Crie um array associativo com nomes e idades
//Imprima estes dados em uma tabela de html
//utilize as tags do elemento table

 $nome1 = [
    'nome' => 'José',
    'idade' => 22,
    'profissao' => 'Analista de TI'
     ];
     
$nome2 = [
    'nome' => 'Cintia',
    'idade' => 25,
    'profissao' => 'Atriz'
     ];
     
$nome3 = [
    'nome' => 'Larissa',
    'idade' => 18,
    'profissao' => 'estudante'
     ];
     
     foreach ($nome1 as $value){
         echo 
        " <table>
            <td>$value</td>
         </table>";
     }
     
       foreach ($nome2 as $value){
         echo 
        " <table>
            <td>$value</td>
         </table>";
     }
     
       foreach ($nome3 as $value){
         echo 
        " <table>
            <td>$value</td>
         </table>";
     }
    
    