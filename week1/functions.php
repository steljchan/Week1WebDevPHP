<?php

// Function Declaration
function name($firstName, $lastName = 'defaultvalue') {
    return "$firstName $lastName";
}

// Function Call
$result1 = name('Mike', 'Taylor');

// Function Call with Named Parameters (PHP 8+)
$result2 = name(firstName: 'Mike', lastName: 'Taylor');

// Function variables params
function nameParams(...$params) {
    return $params[0] . " " . $params[1];
}
$result3 = nameParams("Hello", "World");

// Closure function (dummy simulate Route::get)
$closureResult = "Closure simulated: returns view('welcome')";

// Arrow Function (dummy simulate Route::get)
$arrowResult = "Arrow function simulated: returns view('welcome')";

// Typed parameter and typed return
function display(string $first, string $last) : string {
    return "$first $last";
}
$result4 = display("John", "Doe");

// Typed or null
function displayName(?string $name) {
    return $name ?? "No name provided";
}
$result5 = displayName(null);

// Union type (or)
function displayUnion(string|int $data) {
    return "Data: " . $data;
}
$result6 = displayUnion(2025);

// Intersection type (and)
function count_and_iterate(Iterator&Countable $value) {
    return "This is just an intersection type example.";
}
$result7 = "Intersection type function defined (not executed).";

// Return any type (mixed)
function logInfoMixed(string $info) : mixed {
    return "Mixed return: " . $info;
}
$result8 = logInfoMixed("System running smoothly");

// No return (void)
function logInfoVoid(string $info) : void {
    echo "Void log: " . $info;
}
ob_start();
logInfoVoid("Saving data...");
$result9 = ob_get_clean();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Functions Showcase</title>
    <style>
        body {
            background: #fdf7f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        th {
            background: #f8d7e8;
            padding: 14px;
            font-size: 18px;
            color: #333;
            text-align: center;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #f3e0eb;
        }
        tr:nth-child(even) td {
            background: #fef1f7;
        }
        tr:nth-child(odd) td {
            background: #fff;
        }
        h2 {
            text-align:center;
            color:#cc6699;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h2>🌸 PHP Functions 🌸</h2>
    <table>
        <tr>
            <th>Function / Example</th>
            <th>Result</th>
        </tr>
        <tr>
            <td><code>name("Mike", "Taylor")</code></td>
            <td><?= $result1 ?></td>
        </tr>
        <tr>
            <td><code>name(firstName: "Mike", lastName: "Taylor")</code></td>
            <td><?= $result2 ?></td>
        </tr>
        <tr>
            <td><code>nameParams("Hello", "World")</code></td>
            <td><?= $result3 ?></td>
        </tr>
        <tr>
            <td><code>Closure Function (Route::get)</code></td>
            <td><?= $closureResult ?></td>
        </tr>
        <tr>
            <td><code>Arrow Function (Route::get)</code></td>
            <td><?= $arrowResult ?></td>
        </tr>
        <tr>
            <td><code>display("John", "Doe")</code></td>
            <td><?= $result4 ?></td>
        </tr>
        <tr>
            <td><code>displayName(null)</code></td>
            <td><?= $result5 ?></td>
        </tr>
        <tr>
            <td><code>displayUnion(2025)</code></td>
            <td><?= $result6 ?></td>
        </tr>
        <tr>
            <td><code>count_and_iterate(Iterator&Countable)</code></td>
            <td><?= $result7 ?></td>
        </tr>
        <tr>
            <td><code>logInfoMixed("System running smoothly")</code></td>
            <td><?= $result8 ?></td>
        </tr>
        <tr>
            <td><code>logInfoVoid("Saving data...")</code></td>
            <td><?= $result9 ?></td>
        </tr>
    </table>
</body>
</html>
