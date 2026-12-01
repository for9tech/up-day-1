<?php
$rub = 15000;
$usdRate = 92.5;
$eurRate = 99.8;

$usd = ($rub / $usdRate) * 0.98;
$eur = ($rub / $eurRate) * 0.98;

echo "$rub руб. = " . number_format($usd, 2) . " долларов (с учётом комиссии)<br>";
echo "$rub руб. = " . number_format($eur, 2) . " евро (с учётом комиссии)<br>";

if ($usd < 100) {
    echo "Сумма слишком мала для обмена";
}
?>