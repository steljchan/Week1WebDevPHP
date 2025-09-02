<?php
// ========== Array Declarations ==========
$example = ['Mike', 50.2, true, ['10', '20']];
$names   = ['Mike', 'Peter', 'Shawn', 'John'];

// Direct access
$directAccess = $names[1]; // Peter
$nestedAccess = $example[3][1]; // 20

// Add element
$names[] = 'Micheal';

// Array merge
$array1 = ['Apple', 'Banana'];
$array2 = ['Cherry', 'Dates'];
$array3 = array_merge($array1, $array2);
$array4 = [...$array1, ...$array2];

// Spread concat
$names2 = ['Mike', 'Peter', 'Paul'];
$people = ['John', ...$names2];

// Remove entry
$removedNames = $names;
unset($removedNames[1]); // remove Peter

// Implode
$implodeResult = implode(', ', $names);

// Explode
$text = "Mike,Shawn,John";
$explodeResult = explode(',', $text);

// Foreach loop
$foreachResult = [];
foreach ($names as $n) {
    $foreachResult[] = "Hello $n";
}

// Count
$countNames = count($names);

// Associative array
$person = ['age' => 45, 'genre' => 'men'];
$person['name'] = 'Mike';

// Loop associative
$personLoop = [];
foreach ($person as $key => $value) {
    $personLoop[] = "$key : $value";
}

// Keys & Values
$keys   = array_keys($person);
$values = array_values($person);

// Array filter + map (example with dummy objects)
$peopleObjects = [
    (object)['name' => 'Alice', 'active' => true],
    (object)['name' => 'Bob', 'active' => false],
    (object)['name' => 'Charlie', 'active' => true]
];
$filteredPeople = array_filter($peopleObjects, fn($p) => $p->active);
$onlyNames = array_map(fn($p) => ['name' => $p->name], $peopleObjects);

// Search associative array
$items = [
    ['id' => '100', 'name' => 'product 1'],
    ['id' => '200', 'name' => 'product 2'],
    ['id' => '300', 'name' => 'product 3'],
    ['id' => '400', 'name' => 'product 4'],
];
$found_key = array_search('product 3', array_column($items, 'name'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Arrays Demo</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #fff0f6, #e6f7ff);
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #8e44ad;
            margin-bottom: 25px;
            font-family: "Georgia", serif;
        }
        table {
            width: 95%;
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
            border-bottom: 1px solid #f0f0f0;
        }
        th {
            background: #d291bc;
            color: white;
            font-size: 16px;
            text-align: left;
        }
        tr:nth-child(even) {
            background: #fdf0f5;
        }
        tr:hover {
            background: #ffe6f9;
        }
        td:first-child {
            font-weight: bold;
            color: #6a1b9a;
            width: 30%;
        }
        td:last-child {
            color: #b03060;
        }
        ul {
            margin: 0;
            padding-left: 20px;
        }
        li { margin-bottom: 3px; }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(15px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <h2>🌸 Arrays </h2>
    <table>
        <tr><th>Operation</th><th>Result</th></tr>

        <tr><td>Direct Access (names[1])</td><td><?php echo $directAccess; ?></td></tr>
        <tr><td>Nested Access (example[3][1])</td><td><?php echo $nestedAccess; ?></td></tr>
        <tr><td>After Adding Micheal</td><td><?php echo implode(', ', $names); ?></td></tr>
        <tr><td>Array Merge</td><td><?php echo implode(', ', $array3); ?></td></tr>
        <tr><td>Spread Merge</td><td><?php echo implode(', ', $array4); ?></td></tr>
        <tr><td>Concat with Spread</td><td><?php echo implode(', ', $people); ?></td></tr>
        <tr><td>After Unset Peter</td><td><?php echo implode(', ', $removedNames); ?></td></tr>
        <tr><td>Implode</td><td><?php echo $implodeResult; ?></td></tr>
        <tr><td>Explode</td><td>
            <ul><?php foreach ($explodeResult as $r) echo "<li>$r</li>"; ?></ul>
        </td></tr>
        <tr><td>Foreach Loop</td><td>
            <ul><?php foreach ($foreachResult as $r) echo "<li>$r</li>"; ?></ul>
        </td></tr>
        <tr><td>Count Names</td><td><?php echo $countNames; ?></td></tr>
        <tr><td>Associative Array</td><td>
            <ul><?php foreach ($personLoop as $r) echo "<li>$r</li>"; ?></ul>
        </td></tr>
        <tr><td>Keys</td><td><?php echo implode(', ', $keys); ?></td></tr>
        <tr><td>Values</td><td><?php echo implode(', ', $values); ?></td></tr>
        <tr><td>Filtered People (active only)</td><td>
            <ul><?php foreach ($filteredPeople as $fp) echo "<li>{$fp->name}</li>"; ?></ul>
        </td></tr>
        <tr><td>Mapped Names</td><td>
            <ul><?php foreach ($onlyNames as $on) echo "<li>{$on['name']}</li>"; ?></ul>
        </td></tr>
        <tr><td>Search product 3</td><td><?php echo "Found at index: $found_key"; ?></td></tr>
    </table>
</body>
</html>
