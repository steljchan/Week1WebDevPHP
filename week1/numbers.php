<?php
// Data hasil operasi
$value1 = 10; $value1++;
$value2 = 10; $value2 += 1;
$value3 = 10; $value3--;
$value4 = 10; $value4 -= 1;
$value5 = '59.99'; $isNumeric = is_numeric($value5) ? "true" : "false";
$value6 = 0.80; $round1 = round($value6);
$value7 = 1.49356; $round2 = round($value7, 2);
$value8 = rand(10, 100);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Numbers Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f6f9fc;
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 70%;
            margin: auto;
            border-collapse: collapse;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }
        th, td {
            padding: 12px 18px;
            text-align: left;
        }
        th {
            background: #4a90e2;
            color: white;
            font-size: 16px;
        }
        tr:nth-child(even) {
            background: #f2f6fa;
        }
        tr:hover {
            background: #dceeff;
        }
        td:first-child {
            font-weight: bold;
            color: #333;
        }
        td:last-child {
            color: #0077cc;
        }
    </style>
</head>
<body>
    <h2>🔢 Numbers </h2>
    <table>
        <tr>
            <th>Operation</th>
            <th>Result</th>
        </tr>
        <tr>
            <td>$value1 (10++)</td>
            <td><?php echo $value1; ?></td>
        </tr>
        <tr>
            <td>$value2 (10 += 1)</td>
            <td><?php echo $value2; ?></td>
        </tr>
        <tr>
            <td>$value3 (10--)</td>
            <td><?php echo $value3; ?></td>
        </tr>
        <tr>
            <td>$value4 (10 -= 1)</td>
            <td><?php echo $value4; ?></td>
        </tr>
        <tr>
            <td>is_numeric('59.99')</td>
            <td><?php echo $isNumeric; ?></td>
        </tr>
        <tr>
            <td>round(0.80)</td>
            <td><?php echo $round1; ?></td>
        </tr>
        <tr>
            <td>round(1.49356, 2)</td>
            <td><?php echo $round2; ?></td>
        </tr>
        <tr>
            <td>rand(10, 100)</td>
            <td><?php echo $value8; ?></td>
        </tr>
    </table>
</body>
</html>
