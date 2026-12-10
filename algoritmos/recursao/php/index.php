<?php

/**
 * Recursão - Implementação em PHP
 * Autor: Seu Nome
 * Data: 2025-09-29
 */

/**
 * Função recursiva para calcular o fatorial de um número
 * @param int $n O número para calcular o fatorial
 * @return int O fatorial de n
 * Exemplo: factorial(5) retorna 120
 */
function factorial(int $n): int
{
    if( $n <= 1){
        return 1;
    } else {
        return $n * factorial($n - 1);
    }
}

// Exemplo de uso
$number = 5;
$result = factorial($number);
echo "O fatorial de $number é $result\n"; // Saída: O fatorial de 5 é 120