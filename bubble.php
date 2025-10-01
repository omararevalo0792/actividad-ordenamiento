<?php
function bubbleSortDesc(&$arr) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] < $arr[$j + 1]) {
                // Intercambiar
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
}

// Lista inicial
$numeros = [5, -2, 8, 3, 3, 10, -7];

echo "Antes: ";
print_r($numeros);

bubbleSortDesc($numeros);

echo "Después (descendente): ";
print_r($numeros);
