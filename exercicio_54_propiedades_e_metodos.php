<?php
 //Crie uma classe Pessoa 
 //Crie as propriedades nome e idade
 //E também um método andar
 
 class Pessoa{
    public $nome = "José \n";
    public $idade = 22;
    
    function andar($e){
      echo "Andou $e metros";
    }
 }
 
 $jose = new Pessoa;
 
 echo $jose->nome;
 echo $jose->idade;
 echo "\n";
$jose->andar(25);