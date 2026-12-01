<?php
// Генератор паролей


$login = "pomykalov";


$first3 = mb_strtoupper(mb_substr($login, 0, 3));
$randomNum = rand(100, 999);
$symbols = ["!", "#", "$", "%"];
$randomSymbol = $symbols[rand(0, count($symbols) - 1)];

$password = $first3 . $randomNum . $randomSymbol;


echo "Сгенерированный пароль: $password<br>";
echo "Длина пароля: " . mb_strlen($password) . " символов<br>";


if (mb_strlen($password) < 8) {
    $password = str_pad($password, 8, "!", STR_PAD_RIGHT);
    echo "Пароль дополнен до 8 символов: $password<br>";
}


$visible = mb_substr($password, 0, 2);
$hidden = str_repeat("*", mb_strlen($password) - 2);
$maskedPassword = $visible . $hidden;

echo "Замаскированный пароль: $maskedPassword<br>";
?>