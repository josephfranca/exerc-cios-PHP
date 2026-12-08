<?php
//Crie uma função chamada sumDigits que recebe um número inteiro como parâmetro.

//A função deve calcular a soma dos dígitos desse número.

//Retorne o valor da soma.

function sumDigits($n) {
    $sum = 0;
    while ($n > 0) {
        $digit = $n % 10;
        $sum += $digit;
        $n = floor($n / 10);
    }
    return $sum;
}

echo sumDigits(123);