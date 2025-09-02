<?php
function mergeArrays(&$nums1, $m, $nums2, $n) {
    $i = $m - 1;          // last index of nums1's valid elements
    $j = $n - 1;          // last index of nums2
    $k = $m + $n - 1;     // last index of nums1 (total length)

    while ($j >= 0) {
        if ($i >= 0 && $nums1[$i] > $nums2[$j]) {
            $nums1[$k] = $nums1[$i];
            $i--;
        } else {
            $nums1[$k] = $nums2[$j];
            $j--;
        }
        $k--;
    }
}

function printExample($exampleNum, $nums1, $m, $nums2, $n) {
    $originalNums1 = $nums1; // save original before merge
    mergeArrays($nums1, $m, $nums2, $n);

    echo "<table class='styled-table'>";
    echo "<thead>
            <tr>
                <th colspan='5'>Example $exampleNum</th>
            </tr>
            <tr>
                <th>nums1 (before)</th>
                <th>nums2</th>
                <th>m</th>
                <th>n</th>
                <th>Output (after merge)</th>
            </tr>
          </thead>";
    echo "<tbody>
            <tr>
                <td>[" . implode(", ", $originalNums1) . "]</td>
                <td>[" . implode(", ", $nums2) . "]</td>
                <td>$m</td>
                <td>$n</td>
                <td>[" . implode(", ", $nums1) . "]</td>
            </tr>
          </tbody>";
    echo "</table><br>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tugas Praktikum 1 - Merge Arrays</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 20px;
        }
        h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        .styled-table {
            border-collapse: collapse;
            margin: 25px auto;
            font-size: 16px;
            min-width: 650px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            background: #fff;
        }
        .styled-table thead tr:first-child {
            background-color: #e67e22;
            color: #fff;
            font-size: 18px;
            text-align: center;
        }
        .styled-table thead tr:nth-child(2) {
            background-color: #3498db;
            color: #ffffff;
            text-align: center;
        }
        .styled-table th,
        .styled-table td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .styled-table tbody tr:nth-of-type(even) {
            background-color: #f3f3f3;
        }
        .styled-table tbody tr:hover {
            background-color: #eaf2f8;
        }
    </style>
</head>
<body>
    <h2>=== Tugas Praktikum 1: Merge Sorted Arrays ===</h2>

    <?php
    // Example 1
    printExample(1, [1,2,3,0,0,0], 3, [2,5,6], 3);

    // Example 2
    printExample(2, [1], 1, [], 0);

    // Example 3
    printExample(3, [0], 0, [1], 1);
    ?>
</body>
</html>
