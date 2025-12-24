<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Дозволено лише POST-запити.");
}

$name  = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$q1    = trim($_POST["q1"] ?? "");
$q2    = trim($_POST["q2"] ?? "");
$q3    = trim($_POST["q3"] ?? "");

if ($name === "" || $email === "" || $q1 === "" || $q2 === "" || $q3 === "") {
    exit("Помилка: Заповни всі поля.");
}

date_default_timezone_set("Europe/Kyiv");
$dt = date("Y-m-d H:i:s");

// Запис у БД
$stmt = db()->prepare("
  INSERT INTO responses (created_at, name, email, q1, q2, q3)
  VALUES (?, ?, ?, ?, ?, ?)
");
// ... (тут ваш код запису в базу даних) ...
$stmt->execute([$dt, $name, $email, $q1, $q2, $q3]);

// Замість підключення шаблонів header/footer виводимо лише текст
echo "Дякуємо, $name! Вашу анкету успішно збережено в базі даних о $dt.";
?>