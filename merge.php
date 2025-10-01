<?php
function insertionSort(&$arr) {
    $n = count($arr);
    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i];
        $j = $i - 1;

        while ($j >= 0 && strcasecmp($arr[$j], $key) > 0) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        $arr[$j + 1] = $key;
    }
}

// Lista inicial
$nombres = ["Carlos", "ana", "Pedro", "beatriz", "Luis"];

echo "Antes: ";
print_r($nombres);

insertionSort($nombres);

echo "Después (alfabético): ";
print_r($nombres);
