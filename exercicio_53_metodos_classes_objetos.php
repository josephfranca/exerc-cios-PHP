<?php
 //Crie uma classe Cachorro
 //Crie o método latir e andar
 //Execute o método em novas instâncias da classe
 
 class Cachorro{
     function latir(){
         echo "au au au\n";
     }
     
     function andar($e){
         echo "andou $e metros\n";
     }
 }
 
 $viraLata = new Cachorro;
 
 $viraLata->latir();
 $viraLata->andar(15);
 
 $shitzu = new Cachorro;
 
 $shitzu->latir();
 $shitzu->andar(20);
 
 $pitbull = new Cachorro;
 
 $pitbull->latir();
 $pitbull->andar(30);