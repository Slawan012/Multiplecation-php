<?php
$num = intval(readline("Enter a number: "));

echo "Multiplication Table of $num:\n";

for ($i = 1; $i <= 10; $i++) {
    echo $num . " x " . $i . " = " . ($num * $i) . "\n";
}
?>
