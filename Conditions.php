<?php
$birthYear = 2007;   
$day = "Tuesday";    

$age = date("Y") - $birthYear;
echo "Age: {$age} years old<br>";


echo ($age >= 19) 
    ? "You can buy alcohol and sign contracts yourself<br>" 
    : "You cannot buy alcohol yet<br>";


$unluckyColor = match ($day) {
    "Sunday"    => "Blue",
    "Monday"    => "Red",
    "Tuesday"   => "White, Yellow",
    "Wednesday" => "Pink",
    "Thursday"  => "Black, Purple",
    "Friday"    => "Gray",
    "Saturday"  => "Green",
    default     => null
};

echo $unluckyColor 
    ? "Unlucky color: {$unluckyColor}" 
    : "Please enter a valid day";
?>