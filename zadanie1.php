<?php

$login = "Kurbatov";

$part1 = mb_strtoupper(mb_substr($login, 0, 3));

$part2 = rand(100, 999);

$arr = ["!", "#", "$", "%"];
$part3 = $arr[rand(0, count($arr) - 1)];

$pass = $part1 . $part2 . $part3;

echo "Исходный пароль: " . $pass . "\n";
echo "Длина пароля: " . mb_strlen($pass) . "\n";

if (mb_strlen($pass) < 8) {
    $pass = str_pad($pass, 8, "!");
}

echo "Пароль после дополнения: " . $pass . "\n";
echo "Итоговая длина: " . mb_strlen($pass) . "\n";

$masked = mb_substr($pass, 0, 2) . str_repeat("*", mb_strlen($pass) - 2);
echo "Замаскированный пароль: " . $masked . "\n";
