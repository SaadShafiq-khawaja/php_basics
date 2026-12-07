<?php
$number =5;

for($i=1; $i<=10; $i++ ){
    echo "$number x $i =" . ($number * $i) . "<br>";
}

$students = ['Ali' => 82, 'Sara' => 91, 'Omar' => 45];

$total = 0;
$topName = null;
$topMarks = null;

foreach($students as $name => $marks) {
    $status = $marks<50? 'Fail' : 'Pass';
    echo "$name: $marks ($status)<br>";
    $total += $marks;

    if ($marks > $topMarks) {
        $topMarks = $marks;
        $topName = $name;
    }
}

$average = $total / count($students);
echo 'Average: ' . round($average, 2) . '<br>';
echo "Topper: $topName ($topMarks)";

