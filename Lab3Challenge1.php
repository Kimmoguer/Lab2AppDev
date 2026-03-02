<?php

echo "<h3>Multiplication Table</h3>";

// Outer loop (1 to 10)
for ($i = 1; $i <= 10; $i++) {

    // Inner loop (1 to 10)
    for ($j = 1; $j <= 10; $j++) {

        $result = $i * $j;

        echo $i . " x " . $j . " = " . $result . "<br>";
    }

}

?>