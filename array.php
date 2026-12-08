<?php

$employee = [
    "name" => "Saad",
    "age" => 25,
    "designation" => "Software Engineer",
    "salary" => 100000
];


$employees = [
    "emp1" => [
        "name" => "Saad",
        "age" => 25,
        "role" => "Project Manager",
        "salary" => 100000
    ],

    "emp2" => [
        "name" => "Ali",
        "age" => 28,
        "role" => "Developer",
        "salary" => 120000
    ],

    "emp3" => [
        "name" => "Ahmed",
        "age" => 24,
        "role" => "SEO Specialist",
        "salary" => 80000
    ]
];

// echo $employees["emp1"]["name"]; ?> </br> <?php
// echo $employees["emp2"]["role"];

foreach ($employees as $id => $employee) {

    echo "Employee ID: " . $id . "<br>";
    echo "Name: " . $employee["name"] . "<br>";
    echo "Role: " . $employee["role"] . "<br>";
    echo "Salary: " . $employee["salary"] . "<br>";

    echo "<hr>";
}

foreach ($employees as $employee) {

    if ($employee["salary"] > 90000) {

        echo $employee["name"] . " - ";
        echo $employee["salary"] . "<br>";
    }
}