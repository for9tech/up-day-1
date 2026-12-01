<?php
$fizzCount = 0;

for ($i = 1; $i <= 30; $i++) {
    $parity = ($i % 2 == 0) ? "чётное" : "нечётное";

    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "FizzBuzz ($parity)<br>";
    } elseif ($i % 3 == 0) {
        echo "Fizz ($parity)<br>";
        $fizzCount++;
    } elseif ($i % 5 == 0) {
        echo "Buzz ($parity)<br>";
    } else {
        echo "$i ($parity)<br>";
    }
}

echo "Слово Fizz было напечатано $fizzCount раз.";
?>