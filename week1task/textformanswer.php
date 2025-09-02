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
    $originalNums1 = $nums1; // keep original before merge
    mergeArrays($nums1, $m, $nums2, $n);

    echo "<div style='margin-bottom:20px;'>";
    echo "<h3>Example $exampleNum</h3>";
    echo "<b>Input:</b><br>";
    echo "nums1 = [" . implode(", ", $originalNums1) . "]<br>";
    echo "nums2 = [" . implode(", ", $nums2) . "]<br>";
    echo "m = $m<br>";
    echo "n = $n<br><br>";
    echo "<b>Output:</b><br>";
    echo "[" . implode(", ", $nums1) . "]<br>";
    echo "</div>";
}

echo "<h2>=== Tugas Praktikum 1 ===</h2>";

// Example 1
printExample(1, [1,2,3,0,0,0], 3, [2,5,6], 3);

// Example 2
printExample(2, [1], 1, [], 0);

// Example 3
printExample(3, [0], 0, [1], 1);
?>
