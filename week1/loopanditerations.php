<?php
// ===== For loop =====
$forResults = [];
for ($i = 0; $i < 20; $i++) {
    $forResults[] = "i value = $i";
}

// ===== While loop =====
$number = 1;
$whileResults = [];
while ($number < 10) {
    $whileResults[] = "value : $number";
    $number += 1;
}

// ===== Do While loop =====
$number = 1;
$doWhileResults = [];
do {
    $doWhileResults[] = "value : $number";
    $number += 1;
} while ($number < 10);

// ===== Foreach loop with break / continue =====
$values = ['one', 'two', 'three'];
$foreachResults = [];
foreach ($values as $value) {
    if ($value === 'two') {
        $foreachResults[] = "Stopped at value: $value (break)";
        break; // exit loop
    } elseif ($value === 'three') {
        continue; // skip
    }
    $foreachResults[] = "Current value: $value";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Loops Demo</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #ffe6f2, #fff0f6);
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #b03060;
            margin-bottom: 25px;
            font-family: "Georgia", serif;
        }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
            animation: fadeIn 1s ease-in-out;
        }
        th, td {
            padding: 14px 20px;
        }
        th {
            background: #ff99cc;
            color: white;
            font-size: 16px;
            text-align: left;
        }
        tr:nth-child(even) {
            background: #fff0f5;
        }
        tr:hover {
            background: #ffe6f2;
        }
        td:first-child {
            font-weight: bold;
            color: #b03060;
            width: 30%;
        }
        td:last-child {
            color: #cc3366;
        }
        ul {
            margin: 0;
            padding-left: 20px;
        }
        li {
            margin-bottom: 4px;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(15px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <h2>🌸 Loops & Iterations 🌸</h2>
    <table>
        <tr><th>Loop Type</th><th>Result</th></tr>

        <tr>
            <td>For Loop</td>
            <td>
                <ul>
                    <?php foreach ($forResults as $res) { echo "<li>$res</li>"; } ?>
                </ul>
            </td>
        </tr>

        <tr>
            <td>While Loop</td>
            <td>
                <ul>
                    <?php foreach ($whileResults as $res) { echo "<li>$res</li>"; } ?>
                </ul>
            </td>
        </tr>

        <tr>
            <td>Do While Loop</td>
            <td>
                <ul>
                    <?php foreach ($doWhileResults as $res) { echo "<li>$res</li>"; } ?>
                </ul>
            </td>
        </tr>

        <tr>
            <td>Foreach Loop<br>(with break / continue)</td>
            <td>
                <ul>
                    <?php foreach ($foreachResults as $res) { echo "<li>$res</li>"; } ?>
                </ul>
            </td>
        </tr>
    </table>
</body>
</html>
