<?php
    //Crie uma função que receba um array de itens de supermercado
    //Retorne esse array em forma de string e separado por virgulas
    
    $listaMercado = ["Arroz", "Feijão", "Batata", "Frango"];
    
    function listaString($arr){
        
        $str = "Você levou estes itens do mercado: ";
        for($i = 0; $i < count($arr); $i++){
            $str .= "$arr[$i], ";
            
            if($i + 1 == count($arr)){
                $str .= "$arr[$i]. ";
            }else{
                $str .= "$arr[$i], ";
            }
        }
        
        return $str;
    }
    
    echo listaString($listaMercado);