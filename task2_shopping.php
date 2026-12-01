<?php
// Анализ списка покупок


$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:540";


$items = explode(",", $data);


$names = [];
$prices = [];

foreach ($items as $item) {
    $parts = explode(":", trim($item));
    $names[] = $parts[0];
    $prices[] = (int)$parts[1];
}


$total = array_sum($prices);
$mostExpensive = max($prices);
$cheapest = min($prices);
$average = round($total / count($prices));

echo "<h3>Отчёт по покупкам</h3>";
echo "Общая сумма: $total руб.<br>";
echo "Самый дорогой товар: $mostExpensive руб.<br>";
echo "Самый дешёвый товар: $cheapest руб.<br>";
echo "Средняя цена: $average руб.<br><br>";


function formatPrice($p) {
    return $p . " руб.";
}

echo "<h3>Цены товаров:</h3>";
for ($i = 0; $i < count($names); $i++) {
    echo $names[$i] . ": " . formatPrice($prices[$i]) . "<br>";
}


sort($names);
$sortedList = implode(", ", $names);
echo "<br><h3>Товары по алфавиту:</h3>";
echo $sortedList . "<br>";
?>