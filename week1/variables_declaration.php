<?php
declare(strict_types=1);


$age = isset($_POST['age']) ? (int)$_POST['age'] : 20; // default 20 kalau belum diisi
$ageStr = (string)$age;

// Variable Declarations
// =============================
$name = 'Stella'; // string
$isActive = true; // boolean
$number = 25; // integer
$amount = 99.95; // float
$fruits = ['mango', 'strawberry', 'lychee']; // array

// Constant using const
const MAX_USERS_CONST = 50;

// Constant using define
define('MAX_USERS_DEFINE', 50);

// Assign by reference
$name_1 = "Stella J. Chandra";
$name_2 = &$name_1; // reference to $name_1

// Type check functions
$typeAge = gettype($age);
$isInt = is_int($age);
$isFloat = is_float(12.5);
$isString = is_string($name);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Variable Declarations</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        h2 { color: #333; }
        form { margin-bottom: 20px; }
        table { border-collapse: collapse; width: 80%; margin-top: 20px; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background: #4CAF50; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        code { background: #eee; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body>
    <h2>PHP Variable & Constant Demo</h2>

    <!-- Form Input Age -->
    <form method="post">
        <label for="age">Enter your age:</label>
        <input type="number" name="age" id="age" value="<?= $age ?>">
        <button type="submit">Submit</button>
    </form>

    <!-- Tampilkan umurnya langsungg -->
    <p><strong><?= 'Your age is ' . (string)$age ?></strong></p>

    <table>
        <tr>
            <th>Type</th>
            <th>Variable / Expression</th>
            <th>Value / Result</th>
        </tr>
        <tr>
            <td>String</td>
            <td><code>$name</code></td>
            <td><?= $name ?></td>
        </tr>
        <tr>
            <td>Boolean</td>
            <td><code>$isActive</code></td>
            <td><?= $isActive ? 'true' : 'false' ?></td>
        </tr>
        <tr>
            <td>Integer</td>
            <td><code>$number</code></td>
            <td><?= $number ?></td>
        </tr>
        <tr>
            <td>Float</td>
            <td><code>$amount</code></td>
            <td><?= $amount ?></td>
        </tr>
        <tr>
            <td>Array</td>
            <td><code>$fruits</code></td>
            <td><?= implode(', ', $fruits) ?></td>
        </tr>
        <tr>
            <td>Constant (const)</td>
            <td><code>MAX_USERS_CONST</code></td>
            <td><?= MAX_USERS_CONST ?></td>
        </tr>
        <tr>
            <td>Constant (define)</td>
            <td><code>MAX_USERS_DEFINE</code></td>
            <td><?= MAX_USERS_DEFINE ?></td>
        </tr>
        <tr>
            <td>Reference</td>
            <td><code>$name_2 =& $name_1</code></td>
            <td><?= $name_2 ?></td>
        </tr>
        <tr>
            <td>Type Conversion</td>
            <td><code>(string)$age</code></td>
            <td><?= $ageStr ?></td>
        </tr>
        <tr>
            <td>gettype()</td>
            <td><code>gettype($age)</code></td>
            <td><?= $typeAge ?></td>
        </tr>
        <tr>
            <td>is_int()</td>
            <td><code>is_int($age)</code></td>
            <td><?= $isInt ? 'true' : 'false' ?></td>
        </tr>
        <tr>
            <td>is_float()</td>
            <td><code>is_float(12.5)</code></td>
            <td><?= $isFloat ? 'true' : 'false' ?></td>
        </tr>
        <tr>
            <td>is_string()</td>
            <td><code>is_string($name)</code></td>
            <td><?= $isString ? 'true' : 'false' ?></td>
        </tr>
    </table>
</body>
</html>
