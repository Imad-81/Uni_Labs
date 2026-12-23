<?php

// Variables
$name = "Rahul";
$age = 20;
$marks = 85;

// String
echo "<h2>PHP Program Demonstration</h2>";
echo "Name: " . $name . "<br>";
echo "Age: " . $age . "<br>";
echo "Marks: " . $marks . "<br><br>";

// Operators
$a = 10;
$b = 5;

echo "<b>Arithmetic Operators</b><br>";
echo "Addition: " . ($a + $b) . "<br>";
echo "Subtraction: " . ($a - $b) . "<br>";
echo "Multiplication: " . ($a * $b) . "<br>";
echo "Division: " . ($a / $b) . "<br><br>";

// Array
$subjects = array("WT", "Java", "Python", "DBMS");

echo "<b>Array Elements</b><br>";
foreach($subjects as $subject)
{
    echo $subject . "<br>";
}

echo "<br>";

// Control Structure (If-Else)
echo "<b>Result</b><br>";
if($marks >= 40)
{
    echo "Student Passed<br>";
}
else
{
    echo "Student Failed<br>";
}

echo "<br>";

// Loop
echo "<b>For Loop</b><br>";
for($i=1; $i<=5; $i++)
{
    echo $i . " ";
}

echo "<br><br>";

// User Defined Function
function square($num)
{
    return $num * $num;
}

echo "<b>User Defined Function</b><br>";
echo "Square of 6 = " . square(6);

?>
