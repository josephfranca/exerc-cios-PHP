<?php
 //Crie uma função que recebe características de algum objeto como argumento em array assoativo
 //O array deve conter nome => preco
 //Retorne apenas os itens que custam mais que R$10
 //Imprima o retorno
 
 
 //Criando a função
 function arrassoativo(){
     
     //Criando o array
     $cafeteriaProdutos =[
     "Café preto" => 2.50,
     "Café com leite" => 2.50,
     "Pão de queijo" => 10,
     "Pão de queijo recheado" =>12,
     "Pão na chapa" => 15,
     
     ];
     
     $arr= [];
     
    foreach ($cafeteriaProdutos as $nome => $preco){
         if($preco > 10){
             
             $arr[$nome] = $preco;
             
             //$arr = array_push($nome,$preco);
             //print_r($arr);
             
         }
         
     }
     return $arr;
 }
 
 print_r(arrassoativo());
 
 