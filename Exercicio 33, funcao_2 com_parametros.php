<?php
 //Exercicio 33
 //Criar uma função com dois paramêtros, nome e idade
 //Imprima "Olá eu sou NOME e tenho x anos"
 
 function nomeIdade($nome,$idade){
     echo "Olá eu sou $nome e tenho $idade anos!";
 }
 
 $nome = "José";
 $idade = 22;
 
 nomeIdade($nome,$idade);