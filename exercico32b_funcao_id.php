<?php
//Crie uma função
//Define uma variável nome e sobrenome
//Imprima os valores concatenados

function identificacao(){
    $nome = "José";
    $sobrenome = "França";

    $nomeCompleto = $nome . " " . $sobrenome;

    echo $nomeCompleto;
}

identificacao();
?>