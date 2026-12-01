<?php
// 1. Using a for loop
echo "<h3>1. Using For Loop:</h3>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}

// 2. Using a while loop
echo "<h3>2. Using While Loop:</h3>";
$j = 1;
while ($j <= 10) {
    echo $j . " ";
    $j++;
}

// 3. Using a do-while loop
echo "<h3>3. Using Do-While Loop:</h3>";
$k = 1;
do {
    echo $k . " ";
    $k++;
} while ($k <= 10);
?>