<?php
//Crie um array associativo com chaves com valor de nomes, e valores com pontuação
// Ordene os dados do maior para o menor
//Exiba uma lista, simulando um ranking em html

$arr = [
        'nome' => 'José',
        'pontos' => 10,
        
        'nome' => 'Larissa',
        'pontos' => 2,
        
        'nome' => 'Leticia',
        'pontos' => 8
    ];
    
    arsort($arr);
    
    // foreach ($arr as $pessoa => $value){
    //     echo
    //         " <table>
    //         <td>$pessoa</td>
    //      </table>";
    // }
    
    <?php foreach ($arr as $pessoa => $pontos): ?>
        <li><?= $pessoa ?> -> $pontos ?> pontos</li>;
    <?php endforeach;?>
