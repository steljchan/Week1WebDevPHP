<?php
// ===== Variables for testing =====
$condition   = 10;
$condition2  = 5;
$isActive    = true;
$name        = null;
$isValid     = false;

$user = (object)[
    'profile' => (object)[
        'activate' => function() {
            return "Profile activated!";
        }
    ]
];

$color = 'yellow';
$names = ['Mike', 'Paul', 'John'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Conditionals Demo</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #f0f4ff, #e8faff);
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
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
            background: #34495e;
            color: white;
            font-size: 16px;
            text-align: left;
        }
        tr:nth-child(even) {
            background: #f7fbff;
        }
        tr:hover {
            background: #e9f3ff;
        }
        td:first-child {
            font-weight: bold;
            color: #2c3e50;
            width: 40%;
        }
        td:last-child {
            color: #2980b9;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(15px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <h2>⚡ Conditionals </h2>
    <table>
        <tr><th>Operation</th><th>Result</th></tr>

        <tr><td>If / elseif / else</td><td>
            <?php
            if ($condition == 10) {
                echo 'condition 10';
            } elseif ($condition == 5) {
                echo 'condition 5';
            } else {
                echo 'all other conditions';
            }
            ?>
        </td></tr>

        <tr><td>And condition (&&)</td><td>
            <?php
            if ($condition === 10 && $condition2 === 5) {
                echo '10 and 5';
            }
            ?>
        </td></tr>

        <tr><td>Or condition (||)</td><td>
            <?php
            if ($condition === 10 || $condition2 === 5) {
                echo '10 or 5';
            }
            ?>
        </td></tr>

        <tr><td>One line if ($isActive)</td><td>
            <?php echo $isActive ? "true" : "false"; ?>
        </td></tr>

        <tr><td>Null check</td><td>
            <?php
            if (is_null($name)) {
                echo "Name is null";
            }
            ?>
        </td></tr>

        <tr><td>Ternary operator</td><td>
            <?php echo $isValid ? 'user valid' : 'user not valid'; ?>
        </td></tr>

        <tr><td>Null Coalesce Operator</td><td>
            <?php echo $name ?? 'Mike'; ?>
        </td></tr>

        <tr><td>Null Coalesce Assignment</td><td>
            <?php
            $name ??= 'Mike';
            echo $name;
            ?>
        </td></tr>

        <tr><td>Null Safe Operator</td><td>
            <?php echo $user?->profile?->activate ? ($user->profile->activate)() : 'null'; ?>
        </td></tr>

        <tr><td>Null Safe + Null Coalesce</td><td>
            <?php echo $user?->profile?->activate ? ($user->profile->activate)() : 'Not applicable'; ?>
        </td></tr>

        <tr><td>Spaceship Operator</td><td>
            <?php
            usort($names, function($a, $b) {
                return $a <=> $b;
            });
            echo implode(", ", $names);
            ?>
        </td></tr>

        <tr><td>Switch ($color = yellow)</td><td>
            <?php
            switch ($color) {
                case 'red':
                    echo 'The color is red';
                    break;
                case 'yellow':
                    echo 'The color is yellow';
                    break;
                case 'blue':
                    echo 'The color is blue';
                    break;
                default:
                    echo 'The color is unknown';
            }
            ?>
        </td></tr>

        <tr><td>Match Expression</td><td>
            <?php
            $type = match($color) {
                'red' => 'danger',
                'yellow', 'orange' => 'warning',
                'green' => 'success',
                default => 'Unknown'
            };
            echo $type;
            ?>
        </td></tr>

        <tr><td>Check if variable declared (isset)</td><td>
            <?php
            $colors = ['red' => true];
            echo isset($colors['red']) ? "true" : "false";
            ?>
        </td></tr>
    </table>
</body>
</html>
