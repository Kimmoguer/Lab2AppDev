<?php

echo "<h3>Average Grade</h3>";

$students = [
    [
        'name' => 'John',
        'grades' => [85, 90, 92, 88]
    ],
    [
        'name' => 'Jane',
        'grades' => [95, 88, 91, 87]
    ],
    [
        'name' => 'Joe',
        'grades' => [75, 82, 79, 88]
    ]
];

foreach ($students as $student) {

    $total = 0;
    $count = count($student['grades']);

    foreach ($student['grades'] as $grade) {
        $total += $grade;
    }

    $average = $total / $count;

    echo $student['name'] . ": Average Grade = " . $average . "<br>";
}

?>