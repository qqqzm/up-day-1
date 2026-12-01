<?php

$data = "молоко: 80, хлеб: 45, сыр: 320, яблоки: 150, кофе: 540";

function formatPrice($p)
{
    return $p . " руб.";
}

$names = [];
$prices = [];

foreach (explode(",", $data) as $item) {
    $parts = explode(":", trim($item));
    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}

$total = array_sum($prices);
$max = max($prices);
$min = min($prices);
$avg = round($total / count($prices));

$maxName = $names[array_search($max, $prices)];
$minName = $names[array_search($min, $prices)];

sort($names);
$list = implode(", ", $names);

echo "=Отчёт по покупкам=" . "\n";
echo "Общая сумма: " . formatPrice($total) . "\n";
echo "Самый дорогой: " . $maxName . " (" . formatPrice($max) . ")" . "\n";
echo "Самый дешёвый: " . $minName . " (" . formatPrice($min) . ")" . "\n";
echo "Средняя цена: " . formatPrice($avg) . "\n";
echo "Все товары: " . $list . "\n";