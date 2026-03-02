<?php

$numbers = [1, 2, 3, 4, 5];
$numbers2 = [1, 2, 3, 4, 5, 6, 7, 8, 9, 19];

echo "Sum array using foreach loop<br>";

$sum1 = 0;

foreach ($numbers as $num) {
    $sum1 += $num;
}

echo $sum1;
echo "<br><br>";

echo "Sum array using for loop<br>";

$sum2 = 0;

for ($i = 0; $i < count($numbers2); $i++) {
    $sum2 += $numbers2[$i];
}

echo $sum2;

?>