<?php

echo '<h3>Colors Array</h3>';


$colors = ['red', 'blue', 'green', 'yellow'];


sort($colors);


$colors[] = 'purple';
$colors[] = 'orange';


array_unshift($colors, 'Red Apple');

$key = array_search('green', $colors);
if ($key !== false) {
    $colors[$key] = 'Green mango';
}

print_r($colors);
?>