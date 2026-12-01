<?php
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;

$usd = ($rub / $usdRate) * 0.98;
$eur = ($rub / $eurRate) * 0.98;

$usd = round($usd, 2);
$eur = round($eur, 2);

echo "$rub руб. = $usd долларов (с учётом комиссии)\n";
echo "$rub руб. = $eur евро (с учётом комиссии)\n";

if ($usd < 100) {
    echo "Сумма слишком мала для обмена\n";
}