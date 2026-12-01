<?php

$fizzCount = 0;

for ($i = 1; $i <= 30; $i++) {
    if ($i % 15 == 0) {
        $output = "FizzBuzz";
    } elseif ($i % 3 == 0) {
        $output = "Fizz";
        $fizzCount++;
    } elseif ($i % 5 == 0) {
        $output = "Buzz";
    } else {
        $output = $i;
    }

    $parity = ($i % 2 == 0) ? "чётное" : "нечётное";

    echo $output . " (" . $parity . ")\n";
}

echo "\nFizz встретилось: " . $fizzCount . " раз(а)\n";
