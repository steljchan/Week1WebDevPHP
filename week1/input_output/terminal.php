<?php
declare(strict_types=1);

// Output example
$message = "Hello World";
echo $message . PHP_EOL;

// Debug variables
$names = ["Stella", "Valle", "Gerrard"];
$products = ["Laptop" => 14500000, "Phone" => 8000000];

echo "Debug output for \$names:" . PHP_EOL;
var_dump($names);

echo "Debug output for \$products:" . PHP_EOL;
print_r($products);

// Input from console
$name = readline('What is your name: ');
$age = readline('How old are you: ');

// Result
echo "Nice to meet you, $name!" . PHP_EOL;
echo "You are $age years old." . PHP_EOL;
echo "Next years, you will be " . ($age + 1) . " years old." . PHP_EOL;

//run it in terminal, make sure the path is right